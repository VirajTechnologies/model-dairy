@extends('layouts.employee')
@section('title', "Printer & Profile - Kotha's Phani")
@push('styles')
<style>
  .device-row { display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid var(--border); }
  .device-row:last-child { border-bottom: none; }
  .setting-row { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; }
</style>
@endpush
@section('content')
<header class="app-bar">
  <div class="app-bar-left">
    <a href="{{ route('employee.home') }}" class="back-btn">←</a>
    <div>
      <div class="app-title">Printer &amp; Profile</div>
      <div class="app-subtitle">Bluetooth Thermal Setup</div>
    </div>
  </div>
</header>
<main class="app-content">
  <div class="card">
    <div style="display:flex; align-items:center; gap:12px;">
      <div style="width:48px; height:48px; border-radius:50%; background:var(--primary-soft); color:var(--primary); display:flex; align-items:center; justify-content:center; font-size:20px; font-weight:800;">{{ strtoupper(substr($employee->name, 0, 1).substr(strstr($employee->name, ' ') ?: ' ', 1, 1)) }}</div>
      <div style="flex:1;">
        <div style="font-size:15px; font-weight:800;">{{ $employee->name }}</div>
        <div style="font-size:12px; color:var(--text-muted);">ID: {{ $employee->emp_code }} • +91 {{ $employee->phone }}</div>
        <div style="font-size:12px; color:var(--primary); font-weight:600;">{{ \App\Models\Shop::query()->visibleToEmployee($employee->id)->count() }} shops available</div>
      </div>
    </div>
  </div>
  <div class="card">
    <div class="section-header">
      <span class="section-title">Bluetooth Thermal Printer</span>
      <button id="scanBtBtn" class="btn btn-soft btn-sm" type="button">Scan &amp; Connect</button>
    </div>
    <div id="btUnsupportedNotice" style="display:none; background:#fef3c7; color:#92400e; padding:8px 10px; border-radius:8px; font-size:12px; margin-bottom:10px;">
      Web Bluetooth requires <strong>Chrome on Android</strong> over <strong>HTTPS</strong> (or localhost).
    </div>
    <div class="device-row">
      <div>
        <div id="btDeviceName" style="font-size:14px; font-weight:700;">No printer paired</div>
        <div id="btDeviceMeta" style="font-size:11px; color:var(--text-muted);">Tap "Scan &amp; Connect" and choose your printer (e.g. P502A-0e34)</div>
      </div>
      <span id="btStatusBadge" class="badge" style="background:var(--border); color:var(--text-muted);">Disconnected</span>
    </div>
    <div style="display:flex; gap:8px; margin-top:10px;">
      <button id="testPrintBtn" class="btn btn-primary" style="flex:1;" type="button">🖨️ Print Test Receipt</button>
      <button id="forgetBtBtn" class="btn btn-outline btn-sm" type="button" style="display:none;">Forget</button>
    </div>
  </div>
  <div class="card">
    <div class="section-title" style="margin-bottom:6px;">Print Preferences</div>
    <div class="setting-row">
      <span style="font-size:13px;">Print Mode</span>
      <select id="printModeSelect" class="form-control" style="width:155px; padding:6px 8px; font-size:12px;">
        <option value="auto">Auto (APK / Chrome)</option>
        <option value="rawbt">RawBT (Android APK)</option>
        <option value="ble">Web Bluetooth (Chrome)</option>
      </select>
    </div>
    <div class="setting-row">
      <span style="font-size:13px;">Default Paper Width</span>
      <select id="paperWidthSelect" class="form-control" style="width:110px; padding:6px 8px; font-size:12px;">
        <option value="58mm" {{ ($companySettings['paper_width'] ?? '') === '58mm' ? 'selected' : '' }}>58 mm</option>
        <option value="80mm" {{ ($companySettings['paper_width'] ?? '') === '80mm' ? 'selected' : '' }}>80 mm</option>
      </select>
    </div>
    <div class="setting-row">
      <span style="font-size:13px;">Auto-print on Order Confirm</span>
      <input type="checkbox" checked style="width:18px; height:18px;" />
    </div>
  </div>
  <form method="POST" action="{{ route('employee.logout') }}">
    @csrf
    <button class="btn btn-outline btn-block" style="border-color:var(--danger); color:var(--danger);" type="submit">Sign Out</button>
  </form>
</main>
@include('employee.partials.nav', ['active' => 'printer'])
@endsection
@push('scripts')
<script>
  (function () {
    const scanBtn = document.getElementById('scanBtBtn');
    const testBtn = document.getElementById('testPrintBtn');
    const forgetBtn = document.getElementById('forgetBtBtn');
    const nameEl = document.getElementById('btDeviceName');
    const metaEl = document.getElementById('btDeviceMeta');
    const badgeEl = document.getElementById('btStatusBadge');
    const noticeEl = document.getElementById('btUnsupportedNotice');
    const widthSelect = document.getElementById('paperWidthSelect');
    const modeSelect = document.getElementById('printModeSelect');

    const defaultWidth = @json($companySettings['paper_width'] ?? '58mm');
    const companyName = @json($companySettings['company_name'] ?? "Kotha's Phani");

    widthSelect.value = BtPrinter.getPaperWidth(defaultWidth);
    widthSelect.addEventListener('change', () => {
      BtPrinter.setPaperWidth(widthSelect.value);
      showToast('Paper width set to ' + widthSelect.value);
    });

    modeSelect.value = BtPrinter.getPrintMode();
    modeSelect.addEventListener('change', () => {
      BtPrinter.setPrintMode(modeSelect.value);
      renderStatus();
      showToast('Print mode updated');
    });

    function renderStatus() {
      const useRawBt = BtPrinter.shouldUseRawBt();
      noticeEl.style.display = 'none';

      if (useRawBt) {
        scanBtn.style.display = 'none';
        forgetBtn.style.display = 'none';
        nameEl.textContent = 'RawBT Print Bridge (Android APK)';
        metaEl.textContent = 'Pair P502A-0e34 in the RawBT app, then tap Print Test Receipt';
        badgeEl.className = 'badge badge-success';
        badgeEl.style = '';
        badgeEl.textContent = 'RawBT Active';
        return;
      }

      scanBtn.style.display = 'inline-flex';
      if (!BtPrinter.isSupported()) {
        noticeEl.style.display = 'block';
      }
      const saved = BtPrinter.getSavedPrinter();
      const connected = BtPrinter.isConnected();

      if (connected) {
        const dev = BtPrinter.getActiveDevice();
        nameEl.textContent = dev?.name || saved?.name || 'Bluetooth Printer';
        metaEl.textContent = 'BLE GATT Connected • Ready to print';
        badgeEl.className = 'badge badge-success';
        badgeEl.style = '';
        badgeEl.textContent = 'Connected';
        forgetBtn.style.display = 'inline-flex';
      } else if (saved) {
        nameEl.textContent = saved.name || 'Saved Printer';
        metaEl.textContent = 'Saved • Will auto-connect when printing';
        badgeEl.className = 'badge';
        badgeEl.style.background = '#fef3c7';
        badgeEl.style.color = '#92400e';
        badgeEl.textContent = 'Saved';
        forgetBtn.style.display = 'inline-flex';
      } else {
        nameEl.textContent = 'No printer paired';
        metaEl.textContent = 'Tap "Scan & Connect" and choose your printer (e.g. P502A-0e34)';
        badgeEl.className = 'badge';
        badgeEl.style.background = 'var(--border)';
        badgeEl.style.color = 'var(--text-muted)';
        badgeEl.textContent = 'Disconnected';
        forgetBtn.style.display = 'none';
      }
    }

    scanBtn.addEventListener('click', async () => {
      scanBtn.disabled = true;
      scanBtn.textContent = 'Scanning...';
      try {
        const { device } = await BtPrinter.scanAndConnect();
        showToast('Connected to ' + (device.name || 'Bluetooth Printer'));
      } catch (err) {
        if (err && err.name !== 'NotFoundError') {
          showToast(err.message || 'Could not connect to printer');
        }
      } finally {
        scanBtn.disabled = false;
        scanBtn.textContent = 'Scan & Connect';
        renderStatus();
      }
    });

    testBtn.addEventListener('click', async () => {
      testBtn.disabled = true;
      try {
        await BtPrinter.printTest(companyName, widthSelect.value);
        showToast('Test receipt printed!');
      } catch (err) {
        if (err && err.name !== 'NotFoundError') {
          showToast(err.message || 'Bluetooth print failed');
        }
      } finally {
        testBtn.disabled = false;
        renderStatus();
      }
    });

    forgetBtn.addEventListener('click', () => {
      BtPrinter.clearSavedPrinter();
      renderStatus();
      showToast('Saved printer removed');
    });

    BtPrinter.tryReconnectSaved().finally(renderStatus);
  })();
</script>
@endpush
