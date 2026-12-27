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
        <div style="font-size:12px; color:var(--primary); font-weight:600;">{{ \App\Models\Shop::query()->count() }} shops available</div>
      </div>
    </div>
  </div>
  <div class="card">
    <div class="section-header">
      <span class="section-title">Paired Bluetooth Printers</span>
      <button id="scanBtBtn" class="btn btn-soft btn-sm" type="button">Scan</button>
    </div>
    <div class="device-row">
      <div>
        <div style="font-size:14px; font-weight:700;">MTP-II 58mm Thermal</div>
        <div style="font-size:11px; color:var(--text-muted);">MAC: 00:11:22:33:44:55 • Connected</div>
      </div>
      <span class="badge badge-success">Active</span>
    </div>
    <div class="device-row">
      <div>
        <div style="font-size:14px; font-weight:700;">XP-P300 80mm Portable</div>
        <div style="font-size:11px; color:var(--text-muted);">MAC: 66:77:88:99:AA:BB • Paired</div>
      </div>
      <button class="btn btn-outline btn-sm" type="button" onclick="showToast('Switched to XP-P300 80mm')">Connect</button>
    </div>
    <button class="btn btn-primary btn-block" style="margin-top:10px;" type="button" onclick="showToast('Test receipt sent to MTP-II 58mm!')">🖨️ Print Test Receipt</button>
  </div>
  <div class="card">
    <div class="section-title" style="margin-bottom:6px;">Print Preferences</div>
    <div class="setting-row">
      <span style="font-size:13px;">Default Paper Width</span>
      <select class="form-control" style="width:110px; padding:6px 8px; font-size:12px;">
        <option {{ ($companySettings['paper_width'] ?? '') === '58mm' ? 'selected' : '' }}>58 mm</option>
        <option {{ ($companySettings['paper_width'] ?? '') === '80mm' ? 'selected' : '' }}>80 mm</option>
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
  document.getElementById('scanBtBtn').addEventListener('click', () => showToast('Scanning nearby Bluetooth thermal printers...'));
</script>
@endpush
