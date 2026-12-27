@extends('layouts.employee')
@section('title', "Employee Sign In - Kotha's Phani Field App")
@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/login.css') }}" />
@endpush
@section('content')
<div class="login-shell">
  <div class="login-hero">
    <div class="hero-dots"></div>
    <div class="hero-orb one"></div>
    <div class="hero-orb two"></div>
    <div class="logo-ring">
      <img src="{{ asset('assets/logo.jpg') }}" alt="Kotha's Phani Logo" />
    </div>
    <div class="brand-pill">It's A Brand • Field Sales</div>
    <h1>KOTHA'S PHANI</h1>
    <p>Employee Order &amp; Thermal Billing</p>
    <div class="hero-curve"></div>
  </div>

  <div class="login-body">
    <div style="display:flex; flex-direction:column; gap:11px;">
      <div class="auth-card">
        <div class="auth-header">
          <div>
            <h2>Employee Sign In</h2>
            <p>Enter your admin-issued credentials</p>
          </div>
          <span class="secure-tag">🔒 Encrypted</span>
        </div>

        <form method="POST" action="{{ route('employee.login.submit') }}">
          @csrf
          <div class="form-group">
            <label class="form-label" for="empId">Employee ID or Mobile</label>
            <div class="input-icon-wrap">
              <span class="input-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
              </span>
              <input id="empId" name="login" class="form-control" type="text" value="{{ old('login', 'EMP-104') }}" placeholder="e.g. EMP-104 or 9876543210" required />
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="empPin">4-Digit PIN / Password</label>
            <div class="input-icon-wrap">
              <span class="input-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
              </span>
              <input id="empPin" name="pin" class="form-control" type="password" value="4829" placeholder="Enter PIN or Password" style="padding-right:64px;" required />
              <button type="button" class="pw-toggle" id="togglePw">SHOW</button>
            </div>
          </div>

          @if ($errors->any())
            <div style="color:#b91c1c; font-size:12px; font-weight:700; margin-bottom:10px;">{{ $errors->first() }}</div>
          @endif

          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; font-size:12px;">
            <label style="display:flex; align-items:center; gap:6px; color:var(--text-muted); cursor:pointer;">
              <input type="checkbox" name="remember" checked style="accent-color:var(--primary);" /> Keep signed in
            </label>
            <a href="#" onclick="showToast('Contact Admin to reset your PIN'); return false;" style="color:var(--primary); font-weight:700; text-decoration:none;">Forgot PIN?</a>
          </div>

          <button type="submit" class="btn btn-login btn-block">Sign In to Field App →</button>
        </form>
      </div>

      <div class="workflow-banner">
        <div class="wf-step">
          <div class="wf-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
          </div>
          <span class="wf-label">Visit Shop</span>
        </div>
        <span class="wf-arrow">→</span>
        <div class="wf-step">
          <div class="wf-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
          </div>
          <span class="wf-label">Book Order</span>
        </div>
        <span class="wf-arrow">→</span>
        <div class="wf-step">
          <div class="wf-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
          </div>
          <span class="wf-label">Print Receipt</span>
        </div>
      </div>

      <div class="readiness-grid">
        <div class="readiness-item">
          <div class="readiness-dot green">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6.5 6.5 17.5 17.5 12 23 12 1 17.5 6.5 6.5 17.5"/></svg>
          </div>
          <div>
            <div class="readiness-title">MTP-II 58mm</div>
            <div class="readiness-sub"><span class="live-indicator"></span>BT Ready</div>
          </div>
        </div>
        <div class="readiness-item">
          <div class="readiness-dot red">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 10h-1.26A8 8 0 1 0 9 20h9a5 5 0 0 0 0-10z"/></svg>
          </div>
          <div>
            <div class="readiness-title">Cloud Sync</div>
            <div class="readiness-sub">Online • Laravel</div>
          </div>
        </div>
      </div>
    </div>

    <div class="login-footer">
      Authorized Field Representatives Only • <strong>Kotha's Phani</strong>
      <div style="margin-top:6px;"><a href="{{ route('admin.login') }}" style="color:var(--primary); font-weight:700; text-decoration:none;">Admin Panel</a></div>
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script>
  const togglePw = document.getElementById('togglePw');
  const empPin = document.getElementById('empPin');
  togglePw.addEventListener('click', () => {
    const isPw = empPin.type === 'password';
    empPin.type = isPw ? 'text' : 'password';
    togglePw.textContent = isPw ? 'HIDE' : 'SHOW';
  });
</script>
@endpush
