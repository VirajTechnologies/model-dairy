/**
 * Web Bluetooth ESC/POS Thermal Printer Helper
 * Works on Chrome (Android / Desktop) over HTTPS or localhost with BLE (4.0+) printers.
 */
(function (window) {
  'use strict';

  const STORAGE_KEY_DEVICE = 'dairy_bt_printer_device';
  const STORAGE_KEY_WIDTH = 'dairy_bt_paper_width';
  const STORAGE_KEY_MODE = 'dairy_bt_print_mode'; // 'auto' | 'rawbt' | 'ble'

  // Common BLE thermal printer GATT service UUIDs (including B|POS / P502A / XP / MTP / Rongta)
  const OPTIONAL_SERVICES = [
    '000018f0-0000-1000-8000-00805f9b34fb',
    'e7810a71-73ae-499d-8c15-faa9aef0c3f2',
    '49535343-fe7d-4ae5-8fa9-9fafd205e455',
    '0000ff00-0000-1000-8000-00805f9b34fb',
    '0000ffe0-0000-1000-8000-00805f9b34fb',
    '0000ae30-0000-1000-8000-00805f9b34fb',
    '0000fee7-0000-1000-8000-00805f9b34fb',
    '00001101-0000-1000-8000-00805f9b34fb'
  ];

  const PREFERRED_WRITE_CHARS = [
    '00002af1-0000-1000-8000-00805f9b34fb',
    'bef8d6c9-9c21-4c9e-b632-bd58c1009f9f',
    '49535343-8841-43f4-a8d4-ecbe34729bb3',
    '0000ff02-0000-1000-8000-00805f9b34fb',
    '0000ffe1-0000-1000-8000-00805f9b34fb',
    '0000ae01-0000-1000-8000-00805f9b34fb'
  ];

  let activeDevice = null;
  let activeCharacteristic = null;

  function isSupported() {
    return Boolean(window.isSecureContext && navigator.bluetooth);
  }

  function isAndroid() {
    return /Android/i.test(navigator.userAgent || '');
  }

  function isAndroidWebView() {
    const ua = navigator.userAgent || '';
    return isAndroid() && (/;\s*wv\)/i.test(ua) || Boolean(window.WTN || window.wtn));
  }

  function getPrintMode() {
    try {
      return localStorage.getItem(STORAGE_KEY_MODE) || 'auto';
    } catch (_) {
      return 'auto';
    }
  }

  function setPrintMode(mode) {
    try {
      localStorage.setItem(STORAGE_KEY_MODE, mode);
    } catch (_) {}
    updatePrinterPills();
  }

  function shouldUseRawBt() {
    const mode = getPrintMode();
    if (mode === 'rawbt') return true;
    if (mode === 'ble') return false;
    return isAndroidWebView() || (isAndroid() && !isSupported());
  }

  function bytesToBase64(bytes) {
    let binary = '';
    const chunk = 0x8000;
    for (let i = 0; i < bytes.length; i += chunk) {
      binary += String.fromCharCode.apply(null, bytes.subarray(i, i + chunk));
    }
    return btoa(binary);
  }

  function sendViaRawBtWebSocket(base64Data) {
    return new Promise((resolve, reject) => {
      let settled = false;
      let ws;
      const timer = setTimeout(() => {
        if (!settled) {
          settled = true;
          try { ws && ws.close(); } catch (_) {}
          reject(new Error('RawBT WebSocket timeout'));
        }
      }, 1200);

      try {
        ws = new WebSocket('ws://localhost:40213/');
      } catch (err) {
        clearTimeout(timer);
        reject(err);
        return;
      }

      ws.onopen = () => {
        try {
          ws.send(base64Data);
          if (!settled) {
            settled = true;
            clearTimeout(timer);
            setTimeout(() => { try { ws.close(); } catch (_) {} }, 150);
            resolve({ method: 'rawbt-ws' });
          }
        } catch (err) {
          if (!settled) {
            settled = true;
            clearTimeout(timer);
            reject(err);
          }
        }
      };

      ws.onerror = () => {
        if (!settled) {
          settled = true;
          clearTimeout(timer);
          reject(new Error('RawBT WebSocket unavailable'));
        }
      };
    });
  }

  async function sendViaRawBt(bytes) {
    const base64Data = bytesToBase64(bytes);
    try {
      return await sendViaRawBtWebSocket(base64Data);
    } catch (_) {
      // Fallback to rawbt:base64 intent URI (launches RawBT app to print)
      window.location.href = 'rawbt:base64,' + base64Data;
      return { method: 'rawbt-uri' };
    }
  }

  function getSavedPrinter() {
    try {
      const raw = localStorage.getItem(STORAGE_KEY_DEVICE);
      return raw ? JSON.parse(raw) : null;
    } catch (_) {
      return null;
    }
  }

  function savePrinter(device) {
    if (!device) return;
    try {
      localStorage.setItem(STORAGE_KEY_DEVICE, JSON.stringify({
        id: device.id,
        name: device.name || 'Bluetooth Printer'
      }));
    } catch (_) {}
    updatePrinterPills();
  }

  function clearSavedPrinter() {
    activeDevice = null;
    activeCharacteristic = null;
    try {
      localStorage.removeItem(STORAGE_KEY_DEVICE);
    } catch (_) {}
    updatePrinterPills();
  }

  function getPaperWidth(fallback) {
    try {
      return localStorage.getItem(STORAGE_KEY_WIDTH) || fallback || '58mm';
    } catch (_) {
      return fallback || '58mm';
    }
  }

  function setPaperWidth(width) {
    try {
      localStorage.setItem(STORAGE_KEY_WIDTH, width);
    } catch (_) {}
  }

  function updatePrinterPills() {
    const saved = getSavedPrinter();
    const useRawBt = shouldUseRawBt();
    const label = useRawBt
      ? 'RawBT'
      : (activeDevice?.name || saved?.name || 'No Printer');
    const connected = useRawBt || Boolean(activeDevice && activeDevice.gatt && activeDevice.gatt.connected);
    document.querySelectorAll('.printer-pill').forEach((pill) => {
      const dot = pill.querySelector('.printer-dot');
      pill.textContent = '';
      if (dot) {
        dot.style.background = connected ? '#22c55e' : (saved ? '#f59e0b' : '#94a3b8');
        pill.appendChild(dot);
      }
      pill.appendChild(document.createTextNode(label));
    });
  }

  async function findWritableCharacteristic(server) {
    const services = await server.getPrimaryServices();
    let fallbackChar = null;

    for (const service of services) {
      let chars = [];
      try {
        chars = await service.getCharacteristics();
      } catch (_) {
        continue;
      }

      for (const ch of chars) {
        const uuid = (ch.uuid || '').toLowerCase();
        if (PREFERRED_WRITE_CHARS.includes(uuid) && (ch.properties.write || ch.properties.writeWithoutResponse)) {
          return ch;
        }
        if (!fallbackChar && (ch.properties.writeWithoutResponse || ch.properties.write)) {
          fallbackChar = ch;
        }
      }
    }

    if (!fallbackChar) {
      throw new Error('No writable GATT characteristic found on this Bluetooth printer.');
    }
    return fallbackChar;
  }

  async function connectToDevice(device) {
    if (!device || !device.gatt) {
      throw new Error('Selected device does not support BLE GATT.');
    }

    if (device.gatt.connected && activeDevice?.id === device.id && activeCharacteristic) {
      return { device, characteristic: activeCharacteristic };
    }

    const server = await device.gatt.connect();
    const characteristic = await findWritableCharacteristic(server);

    device.addEventListener('gattserverdisconnected', () => {
      if (activeDevice && activeDevice.id === device.id) {
        activeCharacteristic = null;
        updatePrinterPills();
      }
    });

    activeDevice = device;
    activeCharacteristic = characteristic;
    savePrinter(device);
    updatePrinterPills();
    return { device, characteristic };
  }

  async function tryReconnectSaved() {
    if (!isSupported()) return null;
    if (activeDevice && activeDevice.gatt && activeDevice.gatt.connected && activeCharacteristic) {
      return { device: activeDevice, characteristic: activeCharacteristic };
    }

    const saved = getSavedPrinter();
    if (!saved || typeof navigator.bluetooth.getDevices !== 'function') {
      return null;
    }

    try {
      const devices = await navigator.bluetooth.getDevices();
      const match = devices.find((d) => d.id === saved.id || (saved.name && d.name === saved.name));
      if (!match) return null;
      return await connectToDevice(match);
    } catch (_) {
      return null;
    }
  }

  async function scanAndConnect() {
    if (!isSupported()) {
      throw new Error(
        window.isSecureContext
          ? 'Web Bluetooth is not supported in this browser. Use Chrome on Android.'
          : 'Web Bluetooth requires HTTPS (or localhost).'
      );
    }

    const device = await navigator.bluetooth.requestDevice({
      acceptAllDevices: true,
      optionalServices: OPTIONAL_SERVICES
    });

    return await connectToDevice(device);
  }

  async function ensureConnected() {
    const existing = await tryReconnectSaved();
    if (existing) return existing;
    return await scanAndConnect();
  }

  async function sendBytes(bytes) {
    const { characteristic } = await ensureConnected();
    const chunkSize = 20;
    const useWithoutResponse = Boolean(characteristic.properties.writeWithoutResponse);

    for (let offset = 0; offset < bytes.length; offset += chunkSize) {
      const chunk = bytes.slice(offset, offset + chunkSize);
      if (useWithoutResponse && typeof characteristic.writeValueWithoutResponse === 'function') {
        await characteristic.writeValueWithoutResponse(chunk);
      } else if (typeof characteristic.writeValueWithResponse === 'function') {
        await characteristic.writeValueWithResponse(chunk);
      } else {
        await characteristic.writeValue(chunk);
      }
      await new Promise((resolve) => setTimeout(resolve, 15));
    }
  }

  // Sanitize text for Page0 ASCII thermal printers (e.g. ₹ -> Rs.)
  function sanitizeText(str) {
    return String(str ?? '')
      .replace(/₹/g, 'Rs.')
      .replace(/•/g, '-')
      .replace(/[“”]/g, '"')
      .replace(/[‘’]/g, "'")
      .replace(/[^\x20-\x7E\n]/g, ' ');
  }

  function encodeAscii(str) {
    const clean = sanitizeText(str);
    const out = new Uint8Array(clean.length);
    for (let i = 0; i < clean.length; i++) {
      out[i] = clean.charCodeAt(i) & 0x7f;
    }
    return out;
  }

  function padLine(left, right, width) {
    const l = sanitizeText(left);
    const r = sanitizeText(right);
    const space = width - l.length - r.length;
    if (space >= 1) {
      return l + ' '.repeat(space) + r;
    }
    const maxLeft = Math.max(1, width - r.length - 1);
    return l.slice(0, maxLeft) + ' ' + r;
  }

  function wrapLine(text, width) {
    const clean = sanitizeText(text).trim();
    if (!clean) return [''];
    const words = clean.split(/\s+/);
    const lines = [];
    let current = '';
    for (const w of words) {
      if (!current) {
        current = w;
      } else if (current.length + 1 + w.length <= width) {
        current += ' ' + w;
      } else {
        lines.push(current);
        current = w;
      }
    }
    if (current) lines.push(current);
    return lines;
  }

  function concatBuffers(parts) {
    const total = parts.reduce((sum, p) => sum + p.length, 0);
    const out = new Uint8Array(total);
    let pos = 0;
    for (const p of parts) {
      out.set(p, pos);
      pos += p.length;
    }
    return out;
  }

  function buildEscPosReceipt(data, paperWidth) {
    const cols = paperWidth === '80mm' || paperWidth === 'w80' ? 48 : 32;
    const hr = '-'.repeat(cols);
    const parts = [];

    const pushBytes = (arr) => parts.push(new Uint8Array(arr));
    const pushLine = (text = '') => {
      for (const l of wrapLine(text, cols)) {
        parts.push(encodeAscii(l + '\n'));
      }
    };
    const pushRawLine = (text) => parts.push(encodeAscii(text + '\n'));

    // ESC @ (init)
    pushBytes([0x1b, 0x40]);
    // Center align + Bold + Double size for company name
    pushBytes([0x1b, 0x61, 0x01, 0x1b, 0x45, 0x01, 0x1d, 0x21, 0x01]);
    pushLine(data.companyName || "Kotha's Phani");
    // Normal size + Bold off
    pushBytes([0x1d, 0x21, 0x00, 0x1b, 0x45, 0x00]);
    if (data.tagline) pushLine(data.tagline);
    if (data.gstin) pushLine('GSTIN: ' + data.gstin);

    // Left align
    pushBytes([0x1b, 0x61, 0x00]);
    pushRawLine(hr);
    pushRawLine(padLine('Receipt:', '#' + (data.receiptNo || ''), cols));
    if (data.date) pushRawLine(padLine('Date:', data.date, cols));
    if (data.employee) pushRawLine(padLine('Emp:', data.employee, cols));
    pushRawLine(hr);

    if (data.shopName) pushLine('Shop: ' + data.shopName);
    if (data.shopMeta) pushLine(data.shopMeta);
    if (data.shopAddress) pushLine(data.shopAddress);
    pushRawLine(hr);

    // Items header
    pushBytes([0x1b, 0x45, 0x01]);
    if (cols >= 48) {
      pushRawLine(padLine('Item', 'Qty   Rate     Amt', cols));
    } else {
      pushRawLine(padLine('Item', 'Qty  Rate   Amt', cols));
    }
    pushBytes([0x1b, 0x45, 0x00]);
    pushRawLine(hr);

    for (const item of data.items || []) {
      const qtyStr = String(item.qty).padStart(3, ' ');
      const rateStr = String(item.rate).padStart(5, ' ');
      const amtStr = String(item.amount).padStart(6, ' ');
      const right = cols >= 48
        ? `${qtyStr}  ${rateStr}  ${amtStr}`
        : `${qtyStr} ${rateStr} ${amtStr}`;
      const nameMax = cols - right.length - 1;
      const name = sanitizeText(item.name);
      if (name.length <= nameMax) {
        pushRawLine(padLine(name, right, cols));
      } else {
        pushLine(name);
        pushRawLine(padLine('', right, cols));
      }
    }

    pushRawLine(hr);
    if (data.unitsCount !== undefined) {
      pushRawLine(padLine('Total Units:', String(data.unitsCount), cols));
    }
    if (Number(data.discountAmount) > 0) {
      pushRawLine(
        padLine(
          `Discount (${data.discountPercent}%):`,
          '-Rs.' + Number(data.discountAmount).toFixed(2),
          cols
        )
      );
    }

    // Grand total bold
    pushBytes([0x1b, 0x45, 0x01]);
    pushRawLine(padLine('GRAND TOTAL:', 'Rs.' + Number(data.total || 0).toFixed(2), cols));
    pushBytes([0x1b, 0x45, 0x00]);
    pushRawLine(hr);

    // Center footer
    pushBytes([0x1b, 0x61, 0x01]);
    if (data.paymentMode) pushLine('Payment Mode: ' + String(data.paymentMode).toUpperCase());
    if (data.status === 'Voided') pushLine('*** VOIDED ***');
    if (data.footerNote) pushLine(data.footerNote);

    // Feed 4 lines & cut
    pushBytes([0x0a, 0x0a, 0x0a, 0x0a, 0x1d, 0x56, 0x42, 0x00]);
    return concatBuffers(parts);
  }

  async function printReceipt(data, paperWidth) {
    const width = paperWidth || getPaperWidth('58mm');
    const bytes = buildEscPosReceipt(data, width);
    if (shouldUseRawBt()) {
      await sendViaRawBt(bytes);
      return { name: 'RawBT Printer' };
    }
    await sendBytes(bytes);
    return activeDevice;
  }

  async function printTest(companyName, paperWidth) {
    return await printReceipt({
      companyName: companyName || "Kotha's Phani",
      tagline: 'Bluetooth Printer Test',
      receiptNo: 'TEST-001',
      date: new Date().toLocaleString('en-IN'),
      items: [
        { name: 'Test Milk Packet 500ml', qty: 2, rate: 30, amount: 60 }
      ],
      unitsCount: 2,
      total: 60,
      paymentMode: 'CASH',
      footerNote: 'Printer Connected OK!'
    }, paperWidth);
  }

  document.addEventListener('DOMContentLoaded', updatePrinterPills);

  window.BtPrinter = {
    isSupported,
    isAndroid,
    isAndroidWebView,
    getPrintMode,
    setPrintMode,
    shouldUseRawBt,
    getSavedPrinter,
    clearSavedPrinter,
    getPaperWidth,
    setPaperWidth,
    scanAndConnect,
    tryReconnectSaved,
    printReceipt,
    printTest,
    isConnected: () => Boolean(activeDevice && activeDevice.gatt && activeDevice.gatt.connected),
    getActiveDevice: () => activeDevice,
    updatePrinterPills
  };
})(window);
