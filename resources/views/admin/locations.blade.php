@extends('layouts.admin')
@section('title', 'Employee Locations')
@section('page', 'locations')
@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
  #empMap { height: 440px; width: 100%; border-radius: 8px; border: 1px solid var(--vz-border-color, #e9ebec); z-index: 1; }
</style>
@endpush
@section('content')
<div class="row">
  <div class="col-12">
    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
      <h4 class="mb-sm-0">Employee Live Locations &amp; Route Trace</h4>
      <button type="button" id="refreshLocationsBtn" class="btn btn-primary btn-sm">
        <i class="ri-refresh-line align-bottom me-1"></i> Refresh
      </button>
    </div>
  </div>
</div>

<div class="card mb-3">
  <div class="card-body">
    <div class="row g-2 align-items-end mb-3">
      <div class="col-md-4">
        <label class="form-label" for="traceEmployee">Trace Employee Route</label>
        <select id="traceEmployee" class="form-select">
          <option value="">All Employees (Latest Pins)</option>
          @foreach ($employees as $emp)
            <option value="{{ $emp->id }}">{{ $emp->name }} ({{ $emp->emp_code }})</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label" for="traceDate">Route Date</label>
        <input type="date" id="traceDate" class="form-control" value="{{ today()->toDateString() }}" />
      </div>
      <div class="col-md-5 text-md-end">
        <span class="text-muted fs-12" id="mapStatusText">Auto-refreshing every 30 seconds</span>
      </div>
    </div>
    <div id="empMap"></div>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <h5 class="card-title mb-3">Last Known Locations</h5>
    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle mb-0">
        <thead>
          <tr>
            <th>Emp ID</th>
            <th>Employee</th>
            <th>Coordinates</th>
            <th>Accuracy</th>
            <th>Last Updated</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="locationsTableBody">
          <tr><td colspan="6" class="text-center text-muted">Loading...</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
@push('page-scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
  (function () {
    const dataUrl = @json(route('admin.locations.data'));
    const empSelect = document.getElementById('traceEmployee');
    const dateInput = document.getElementById('traceDate');
    const refreshBtn = document.getElementById('refreshLocationsBtn');
    const statusText = document.getElementById('mapStatusText');
    const tableBody = document.getElementById('locationsTableBody');

    let map = null;
    let markerLayer = null;
    let trailLayer = null;

    if (typeof L !== 'undefined') {
      map = L.map('empMap').setView([16.5062, 80.6480], 11);
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
      }).addTo(map);
      markerLayer = L.layerGroup().addTo(map);
      trailLayer = L.layerGroup().addTo(map);
    } else {
      document.getElementById('empMap').innerHTML =
        '<div class="d-flex align-items-center justify-content-center h-100 text-muted">Map library unavailable. Use the table below to open Google Maps.</div>';
    }

    function escapeHtml(val) {
      return String(val ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }

    function renderTable(employees) {
      if (!employees.length) {
        tableBody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">No active employees found.</td></tr>';
        return;
      }

      tableBody.innerHTML = employees.map((emp) => {
        const hasCoords = emp.lat !== null && emp.lng !== null;
        const coordsHtml = hasCoords
          ? `<code>${emp.lat.toFixed(5)}, ${emp.lng.toFixed(5)}</code>`
          : '<span class="text-muted">Not captured yet</span>';
        const accHtml = emp.accuracy !== null ? `${emp.accuracy} m` : '—';
        const timeHtml = hasCoords
          ? `<strong>${escapeHtml(emp.last_seen_human)}</strong><div class="text-muted fs-12">${escapeHtml(emp.last_seen_time)}</div>`
          : '<span class="text-muted">Never</span>';
        const actionsHtml = hasCoords
          ? `<button type="button" class="btn btn-soft-primary btn-sm me-1 js-trace-emp" data-id="${emp.id}">Trace</button>` +
            `<a class="btn btn-soft-success btn-sm" target="_blank" rel="noopener" href="https://www.google.com/maps?q=${emp.lat},${emp.lng}">Google Maps</a>`
          : '<span class="text-muted fs-12">—</span>';

        return `<tr>
          <td><strong>${escapeHtml(emp.emp_code)}</strong></td>
          <td><strong>${escapeHtml(emp.name)}</strong><div class="text-muted fs-12">${escapeHtml(emp.phone)}</div></td>
          <td>${coordsHtml}</td>
          <td>${accHtml}</td>
          <td>${timeHtml}</td>
          <td class="text-nowrap">${actionsHtml}</td>
        </tr>`;
      }).join('');
    }

    function renderMap(employees, trail, selectedEmpId) {
      if (!map) return;
      markerLayer.clearLayers();
      trailLayer.clearLayers();

      const bounds = [];

      if (selectedEmpId && trail.length) {
        const latlngs = trail.map((pt) => [pt.lat, pt.lng]);
        L.polyline(latlngs, { color: '#405189', weight: 4, opacity: 0.85 }).addTo(trailLayer);
        trail.forEach((pt, idx) => {
          const isLast = idx === trail.length - 1;
          const marker = L.circleMarker([pt.lat, pt.lng], {
            radius: isLast ? 8 : 5,
            color: isLast ? '#dc2626' : '#405189',
            fillColor: isLast ? '#ef4444' : '#6366f1',
            fillOpacity: 0.9
          }).addTo(trailLayer);
          marker.bindPopup(`<strong>${isLast ? 'Latest Point' : 'Point #' + (idx + 1)}</strong><br>Time: ${escapeHtml(pt.time)}<br>Event: ${escapeHtml(pt.event)}`);
          bounds.push([pt.lat, pt.lng]);
        });
      } else {
        employees.forEach((emp) => {
          if (emp.lat === null || emp.lng === null) return;
          if (selectedEmpId && String(emp.id) !== String(selectedEmpId)) return;
          const marker = L.marker([emp.lat, emp.lng]).addTo(markerLayer);
          marker.bindPopup(
            `<strong>${escapeHtml(emp.name)}</strong> (${escapeHtml(emp.emp_code)})<br>` +
            `Updated: ${escapeHtml(emp.last_seen_human)}<br>` +
            `<a href="https://www.google.com/maps?q=${emp.lat},${emp.lng}" target="_blank" rel="noopener">Open in Google Maps</a>`
          );
          bounds.push([emp.lat, emp.lng]);
        });
      }

      if (bounds.length) {
        map.fitBounds(bounds, { padding: [36, 36], maxZoom: 15 });
      }
    }

    async function loadLocations() {
      const params = new URLSearchParams();
      if (empSelect.value) params.set('employee_id', empSelect.value);
      if (dateInput.value) params.set('date', dateInput.value);

      try {
        const res = await fetch(`${dataUrl}?${params.toString()}`, {
          headers: { 'Accept': 'application/json' }
        });
        if (!res.ok) return;
        const json = await res.json();
        renderTable(json.employees || []);
        renderMap(json.employees || [], json.trail || [], empSelect.value);
        statusText.textContent = 'Last refreshed: ' + new Date().toLocaleTimeString();
      } catch (_) {}
    }

    tableBody.addEventListener('click', (e) => {
      const btn = e.target.closest('.js-trace-emp');
      if (!btn) return;
      empSelect.value = btn.getAttribute('data-id');
      loadLocations();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    empSelect.addEventListener('change', loadLocations);
    dateInput.addEventListener('change', loadLocations);
    refreshBtn.addEventListener('click', loadLocations);

    loadLocations();
    setInterval(loadLocations, 30000);
  })();
</script>
@endpush
