const ADMIN_DATA = {
  employees: [
    { id: 'EMP-104', name: 'Rajesh Kumar', phone: '98765 43210', username: 'rajesh.k', route: 'North Zone - Route A', shops: 12, visited: 6, firstBill: '07:45 AM', lastBill: '12:24 PM', printer: 'Online', todaySales: 14890, monthSales: 284500, status: 'Active' },
    { id: 'EMP-105', name: 'Suresh Verma', phone: '98765 11220', username: 'suresh.v', route: 'South Zone - Route B', shops: 15, visited: 11, firstBill: '07:30 AM', lastBill: '12:10 PM', printer: 'Online', todaySales: 18420, monthSales: 342100, status: 'Active' },
    { id: 'EMP-106', name: 'Anitha Rao', phone: '98765 22330', username: 'anitha.r', route: 'East Zone - Route C', shops: 10, visited: 7, firstBill: '08:05 AM', lastBill: '11:52 AM', printer: 'Online', todaySales: 11250, monthSales: 215800, status: 'Active' },
    { id: 'EMP-107', name: 'Vikram Singh', phone: '98765 33440', username: 'vikram.s', route: 'West Zone - Route D', shops: 9, visited: 0, firstBill: '—', lastBill: '—', printer: 'Offline', todaySales: 0, monthSales: 168400, status: 'Inactive' }
  ],
  products: [
    { sku: 'PRD-01', name: 'Full Cream Milk', unit: '500 ml Pouch', category: 'Milk', price: 32, status: 'In Stock', image: '' },
    { sku: 'PRD-02', name: 'Toned Milk', unit: '500 ml Pouch', category: 'Milk', price: 26, status: 'In Stock', image: '' },
    { sku: 'PRD-03', name: 'Double Toned Milk', unit: '1 Litre Pack', category: 'Milk', price: 48, status: 'In Stock', image: '' },
    { sku: 'PRD-04', name: 'Fresh Farm Curd', unit: '400 g Cup', category: 'Milk', price: 38, status: 'In Stock', image: '../assets/products/fresh-curd.jpg' },
    { sku: 'PRD-05', name: 'Masala Buttermilk', unit: '200 ml Pack', category: 'Milk', price: 15, status: 'In Stock', image: '' },
    { sku: 'PRD-06', name: 'Instant Poha Cup', unit: '80 g Cup', category: 'Instant Food', price: 35, status: 'In Stock', image: '../assets/products/instant-poha.jpg' },
    { sku: 'PRD-07', name: 'Instant Upma Mix', unit: '200 g Pack', category: 'Instant Food', price: 55, status: 'In Stock', image: '../assets/products/instant-upma.jpg' },
    { sku: 'PRD-08', name: 'Instant Idli & Dosa Batter', unit: '1 kg Pouch', category: 'Instant Food', price: 85, status: 'In Stock', image: '' },
    { sku: 'PRD-09', name: 'Ready-to-Eat Paneer Masala', unit: '300 g Pack', category: 'Instant Food', price: 120, status: 'Low Stock', image: '' }
  ],
  shops: [
    { id: 'SHP-201', name: 'Sri Lakshmi Super Mart', owner: 'Venkatesh Rao', phone: '98450 11223', area: 'MG Road', route: 'North Zone - Route A', employee: 'Rajesh Kumar', tier: 'Gold (5% Off)', orders: 24, totalSpend: 58400, creditDue: 0 },
    { id: 'SHP-202', name: 'Annapurna Dairy & Bakery', owner: 'Suresh Nair', phone: '98450 22334', area: 'Indiranagar', route: 'North Zone - Route A', employee: 'Rajesh Kumar', tier: 'Standard (0%)', orders: 19, totalSpend: 41200, creditDue: 4820 },
    { id: 'SHP-203', name: 'Ganesh Provision Store', owner: 'Mahesh Gowda', phone: '98450 33445', area: 'Jayanagar', route: 'South Zone - Route B', employee: 'Suresh Verma', tier: 'Silver (3% Off)', orders: 31, totalSpend: 76900, creditDue: 7500 },
    { id: 'SHP-204', name: 'Fresh Mart Hypermarket', owner: 'Kavitha Shetty', phone: '98450 44556', area: 'Koramangala', route: 'South Zone - Route B', employee: 'Suresh Verma', tier: 'Gold (5% Off)', orders: 28, totalSpend: 112500, creditDue: 14200 },
    { id: 'SHP-205', name: 'Balaji Milk Parlour', owner: 'Ramesh Babu', phone: '98450 55667', area: 'BTM Layout', route: 'East Zone - Route C', employee: 'Anitha Rao', tier: 'Standard (0%)', orders: 15, totalSpend: 29800, creditDue: 2150 }
  ],
  orders: [
    { receiptNo: 'MD-2026-8842', date: '2026-12-18 12:24', shop: 'Sri Lakshmi Super Mart', employee: 'Rajesh Kumar', items: 3, payment: 'Cash', total: 1388, status: 'Confirmed' },
    { receiptNo: 'MD-2026-8841', date: '2026-12-18 11:15', shop: 'Fresh Mart Hypermarket', employee: 'Suresh Verma', items: 6, payment: 'UPI', total: 5600, status: 'Confirmed' },
    { receiptNo: 'MD-2026-8840', date: '2026-12-18 10:05', shop: 'Balaji Milk Parlour', employee: 'Anitha Rao', items: 4, payment: 'Cash', total: 2140, status: 'Confirmed' },
    { receiptNo: 'MD-2026-8839', date: '2026-12-18 09:42', shop: 'Ganesh Provision Store', employee: 'Suresh Verma', items: 5, payment: 'UPI', total: 3140, status: 'Confirmed' },
    { receiptNo: 'MD-2026-8812', date: '2026-12-17 17:20', shop: 'Annapurna Dairy & Bakery', employee: 'Rajesh Kumar', items: 3, payment: 'Credit', total: 1820, status: 'Confirmed' }
  ],
  credits: [
    { shopId: 'SHP-204', shop: 'Fresh Mart Hypermarket', owner: 'Kavitha Shetty', employee: 'Suresh Verma', due: 14200, aging: '15+ Days', lastPaid: '2026-12-02' },
    { shopId: 'SHP-203', shop: 'Ganesh Provision Store', owner: 'Mahesh Gowda', employee: 'Suresh Verma', due: 7500, aging: '7+ Days', lastPaid: '2026-12-10' },
    { shopId: 'SHP-202', shop: 'Annapurna Dairy & Bakery', owner: 'Suresh Nair', employee: 'Rajesh Kumar', due: 4820, aging: 'Current', lastPaid: '2026-12-14' },
    { shopId: 'SHP-205', shop: 'Balaji Milk Parlour', owner: 'Ramesh Babu', employee: 'Anitha Rao', due: 2150, aging: 'Current', lastPaid: '2026-12-15' }
  ],
  auditLogs: [
    { time: '2026-12-18 11:40', actor: 'Admin Manager', action: 'Updated Image', target: 'Fresh Farm Curd (PRD-04)', detail: 'Uploaded new studio photo' },
    { time: '2026-12-18 09:15', actor: 'Admin Manager', action: 'Route Cover', target: 'West Zone - Route D', detail: 'Temporarily covered by Anitha Rao' },
    { time: '2026-12-17 18:10', actor: 'Admin Manager', action: 'PIN Reset', target: 'Rajesh Kumar (EMP-104)', detail: 'Sent new 4-digit PIN' }
  ],
  defaultSettings: {
    companyName: "KOTHA'S PHANI",
    tagline: "It's A Brand • Field Distribution",
    gstin: '29AABCK1234F1Z5',
    address: 'Plot 42, Dairy Industrial Estate, Bengaluru',
    phone: '+91 80 4123 9900',
    receiptPrefix: 'MD-2026-',
    paperWidth: '58mm',
    footerNote: 'Thank you for your business!'
  }
};

function showAdminToast(msg, type) {
  const toastEl = document.getElementById('adminToast');
  if (!toastEl || !window.bootstrap) return;
  const isError = type === 'danger';
  document.getElementById('adminToastTitle').textContent = isError ? 'Error' : 'Success';
  document.getElementById('adminToastMessage').textContent = msg;
  bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 4000 }).show();
}

document.addEventListener('DOMContentLoaded', function () {
  const flash = document.body.getAttribute('data-flash');
  if (flash) showAdminToast(flash, document.body.getAttribute('data-flash-type') || 'success');
});

function downloadCSV(filename, rows) {
  const csv = rows.map(function (r) {
    return r.map(function (v) { return '"' + String(v).replace(/"/g, '""') + '"'; }).join(',');
  }).join('\n');
  const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = filename;
  a.click();
  URL.revokeObjectURL(url);
}

function formatINR(value) {
  return '₹' + Number(value || 0).toLocaleString('en-IN');
}

function escapeHtml(value) {
  return String(value ?? '').replace(/[&<>"']/g, function (ch) {
    return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[ch];
  });
}

function csrfToken() {
  const meta = document.querySelector('meta[name="csrf-token"]');
  return meta ? meta.getAttribute('content') : '';
}

function initDataTable(selector, options) {
  if (!window.jQuery || !jQuery.fn || !jQuery.fn.DataTable) return null;
  const $table = jQuery(selector);
  if (jQuery.fn.DataTable.isDataTable(selector)) {
    $table.DataTable().destroy();
  }
  return $table.DataTable(Object.assign({
    pageLength: 5,
    lengthMenu: [5, 10, 25, 50],
    order: [],
    language: {
      search: 'Search:',
      lengthMenu: 'Show _MENU_ entries',
      processing: 'Loading...'
    }
  }, options || {}));
}

function initAjaxDataTable(selector, options) {
  options = options || {};
  const filters = options.filters || [];
  const resetId = options.reset;
  const ajaxUrl = options.ajax;
  delete options.filters;
  delete options.reset;

  options.processing = options.processing !== false;
  options.serverSide = true;
  options.ajax = {
    url: ajaxUrl,
    data: function (payload) {
      filters.forEach(function (field) {
        const el = document.getElementById(field.id);
        payload[field.name] = el ? el.value : '';
      });
    }
  };

  const table = initDataTable(selector, options);
  if (!table) return null;

  function reload() {
    table.ajax.reload();
  }
  filters.forEach(function (field) {
    const el = document.getElementById(field.id);
    if (!el) return;
    el.addEventListener('change', reload);
    if (el.tagName === 'INPUT') el.addEventListener('input', reload);
  });
  const reset = document.getElementById(resetId);
  if (reset) {
    reset.addEventListener('click', function () {
      filters.forEach(function (field) {
        const el = document.getElementById(field.id);
        if (el) el.value = '';
      });
      reload();
    });
  }

  return table;
}

function tableRowData(table, el) {
  return table.row(jQuery(el).closest('tr')).data() || {};
}

function statusToggleForm(action, isActive) {
  const label = isActive ? 'Deactivate' : 'Activate';
  const icon = isActive ? 'ri-toggle-fill' : 'ri-toggle-line';
  return '<form class="d-inline" method="POST" action="' + escapeHtml(action) + '">' +
    '<input type="hidden" name="_token" value="' + escapeHtml(csrfToken()) + '">' +
    '<button class="btn btn-soft-warning btn-sm btn-icon" title="' + label + '" aria-label="' + label + '"><i class="' + icon + '"></i></button></form>';
}

function destroyDataTable(selector) {
  if (!window.jQuery || !jQuery.fn || !jQuery.fn.DataTable) return;
  if (jQuery.fn.DataTable.isDataTable(selector)) {
    jQuery(selector).DataTable().destroy();
  }
}

const listFilterState = {};
let listFilterSearchReady = false;

function ensureListFilterSearch() {
  if (listFilterSearchReady || !window.jQuery || !jQuery.fn || !jQuery.fn.dataTable) return;
  jQuery.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
    const state = listFilterState[settings.nTable.id];
    if (!state) return true;
    const row = settings.aoData[dataIndex] && settings.aoData[dataIndex].nTr;
    if (!row) return true;
    return (state.fields || []).every(function (field) {
      const el = document.getElementById(field.id);
      if (!el || !el.value) return true;
      const rowValue = row.getAttribute('data-' + field.attr) || '';
      if (field.type === 'from') return rowValue >= el.value;
      if (field.type === 'to') return rowValue <= el.value;
      return rowValue === el.value;
    });
  });
  listFilterSearchReady = true;
}

function bindListFilters(tableSelector, table, options) {
  if (!table) return;
  const tableId = String(tableSelector).replace('#', '');
  ensureListFilterSearch();
  listFilterState[tableId] = options || { fields: [] };
  function apply() {
    table.draw();
  }
  (options.fields || []).forEach(function (field) {
    const el = document.getElementById(field.id);
    if (!el) return;
    el.addEventListener('change', apply);
    if (el.type === 'date') el.addEventListener('input', apply);
  });
  const reset = document.getElementById(options.reset);
  if (reset) {
    reset.addEventListener('click', function () {
      (options.fields || []).forEach(function (field) {
        const el = document.getElementById(field.id);
        if (el) el.value = '';
      });
      apply();
    });
  }
}

function getReceiptSettings() {
  try {
    const raw = localStorage.getItem('kp_settings');
    if (raw) return Object.assign({}, ADMIN_DATA.defaultSettings, JSON.parse(raw));
  } catch (e) {}
  return Object.assign({}, ADMIN_DATA.defaultSettings);
}

function dairyThemeScripts(extra) {
  const theme = '../admin-theme/assets';
  const scripts = [
    theme + '/libs/bootstrap/js/bootstrap.bundle.min.js',
    theme + '/libs/simplebar/simplebar.min.js',
    theme + '/libs/node-waves/waves.min.js',
    theme + '/libs/feather-icons/feather.min.js',
    theme + '/js/plugins.js',
    theme + '/js/app.js'
  ].concat(extra || []);
  return scripts;
}
