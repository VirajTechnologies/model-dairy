@extends('layouts.employee')
@section('title', "Home - Kotha's Phani App")
@push('styles')
<style>
  .big-order-btn { background: linear-gradient(135deg, #C20116 0%, #940111 100%); color: #ffffff; border-radius: 18px; padding: 18px 20px; display: flex; align-items: center; justify-content: space-between; text-decoration: none; box-shadow: 0 10px 24px rgba(194, 1, 22, 0.25); }
  .big-order-left { display: flex; align-items: center; gap: 14px; }
  .big-icon-circle { width: 50px; height: 50px; border-radius: 14px; background: rgba(255, 255, 255, 0.2); display: flex; align-items: center; justify-content: center; font-size: 26px; }
  .big-order-title { font-size: 19px; font-weight: 800; line-height: 1.2; }
  .big-order-sub { font-size: 13px; opacity: 0.9; margin-top: 2px; }
  .two-tiles { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
  .simple-tile { background: #ffffff; border: 1.5px solid var(--border); border-radius: 16px; padding: 14px 12px; text-decoration: none; color: var(--text); display: flex; align-items: center; gap: 10px; box-shadow: var(--shadow); }
  .tile-emoji { width: 40px; height: 40px; border-radius: 12px; background: var(--primary-soft); display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
  .tile-label { font-size: 15px; font-weight: 800; }
  .today-strip { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
  .today-box { background: #ffffff; border: 1px solid var(--border); border-radius: 14px; padding: 12px 14px; text-align: center; }
  .today-num { font-size: 22px; font-weight: 800; color: var(--text); }
  .today-lbl { font-size: 12px; color: var(--text-muted); font-weight: 600; margin-top: 2px; }
  .chart-card { background: #ffffff; border: 1px solid var(--border); border-radius: 16px; padding: 14px; box-shadow: var(--shadow); display: flex; flex-direction: column; gap: 12px; }
  .chart-head { display: flex; justify-content: space-between; align-items: center; }
  .chart-title { font-size: 13.5px; font-weight: 800; color: var(--text); }
  .chart-sub { font-size: 11px; color: var(--text-muted); font-weight: 600; }
  .bar-chart { display: grid; grid-template-columns: repeat(7, 1fr); gap: 6px; align-items: end; height: 112px; padding-top: 16px; }
  .bar-col { display: flex; flex-direction: column; align-items: center; gap: 5px; height: 100%; justify-content: flex-end; }
  .bar-val { font-size: 9.5px; font-weight: 700; color: var(--text-muted); white-space: nowrap; }
  .bar-track { width: 100%; max-width: 24px; height: 68px; background: #f1f5f9; border-radius: 8px; display: flex; align-items: flex-end; overflow: hidden; }
  .bar-fill { width: 100%; border-radius: 8px 8px 0 0; background: #fca5a5; transition: height 0.3s ease; }
  .bar-fill.today { background: linear-gradient(180deg, #C20116 0%, #940111 100%); }
  .bar-lbl { font-size: 10.5px; font-weight: 700; color: var(--text-muted); }
  .bar-lbl.today { color: var(--primary); }
  .stack-bar { height: 10px; border-radius: 999px; background: #f1f5f9; overflow: hidden; display: flex; }
  .stack-seg { height: 100%; }
  .legend-row { display: flex; flex-wrap: wrap; gap: 10px; justify-content: space-between; font-size: 11.5px; }
  .legend-item { display: flex; align-items: center; gap: 5px; font-weight: 700; color: var(--text); }
  .legend-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
  .visit-track { height: 8px; background: #f1f5f9; border-radius: 999px; overflow: hidden; }
  .visit-fill { height: 100%; background: var(--success); border-radius: 999px; }
  .simple-shop-card { background: #ffffff; border: 1px solid var(--border); border-radius: 14px; padding: 14px; display: flex; align-items: center; justify-content: space-between; gap: 10px; box-shadow: var(--shadow); }
  .simple-shop-name { font-size: 15.5px; font-weight: 800; color: var(--text); }
  .simple-shop-area { font-size: 13px; color: var(--text-muted); margin-top: 3px; }
  .tap-order-btn { background: var(--success); color: #ffffff; padding: 10px 16px; border-radius: 10px; font-size: 14px; font-weight: 800; text-decoration: none; white-space: nowrap; }
  .header-logo { width: 36px; height: 36px; border-radius: 50%; background: #ffffff; padding: 2px; object-fit: cover; flex-shrink: 0; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2); }
  .menu-btn { width: 38px; height: 38px; border-radius: 10px; background: rgba(255, 255, 255, 0.18); border: none; color: #ffffff; font-size: 20px; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; }
  .drawer-backdrop { position: absolute; inset: 0; background: rgba(15, 23, 42, 0.5); display: none; z-index: 80; }
  .drawer-backdrop.open { display: block; }
  .drawer-panel { position: absolute; top: 0; left: 0; bottom: 0; width: 265px; background: #ffffff; box-shadow: 8px 0 28px rgba(0, 0, 0, 0.2); display: flex; flex-direction: column; z-index: 81; transform: translateX(-100%); transition: transform 0.22s ease; }
  .drawer-backdrop.open .drawer-panel { transform: translateX(0); }
  .drawer-header { background: linear-gradient(135deg, #C20116, #940111); color: #ffffff; padding: 20px 16px; display: flex; align-items: center; gap: 12px; }
  .drawer-logo { width: 46px; height: 46px; border-radius: 50%; background: #ffffff; padding: 2px; object-fit: cover; }
  .drawer-links { padding: 12px; display: flex; flex-direction: column; gap: 6px; flex: 1; }
  .drawer-link { display: flex; align-items: center; gap: 12px; padding: 12px 14px; border-radius: 12px; text-decoration: none; color: var(--text); font-size: 15px; font-weight: 700; background: none; border: none; width: 100%; text-align: left; cursor: pointer; }
  .drawer-link.active { background: var(--primary-soft); color: var(--primary); }
  .drawer-footer { padding: 12px; border-top: 1px solid var(--border); }
</style>
@endpush
@section('content')
<header class="app-bar">
  <div class="app-bar-left">
    <button id="openMenuBtn" class="menu-btn" aria-label="Open menu">☰</button>
    <img src="{{ asset('assets/logo.jpg') }}" alt="Kotha's Phani Logo" class="header-logo" />
    <div>
      <div class="app-title">Hello, {{ first_name($employee->name) }}</div>
      <div class="app-subtitle">Ready to take orders</div>
    </div>
  </div>
  <a href="{{ route('employee.printer') }}" class="printer-pill"><span class="printer-dot"></span>Printer OK</a>
</header>

<main class="app-content">
  <a href="{{ route('employee.orders.create') }}" class="big-order-btn">
    <div class="big-order-left">
      <div class="big-icon-circle">🛒</div>
      <div>
        <div class="big-order-title">Take New Order</div>
        <div class="big-order-sub">Select shop &amp; print bill</div>
      </div>
    </div>
    <span style="font-size:24px; font-weight:800;">→</span>
  </a>

  <div class="two-tiles">
    <a href="{{ route('employee.shops', ['new' => 1]) }}" class="simple-tile"><div class="tile-emoji">🏪</div><div class="tile-label">Add Shop</div></a>
    <a href="{{ route('employee.collections') }}" class="simple-tile"><div class="tile-emoji">💰</div><div class="tile-label">Collect Due</div></a>
    <a href="{{ route('employee.history') }}" class="simple-tile"><div class="tile-emoji">🧾</div><div class="tile-label">My Orders</div></a>
    <a href="{{ route('employee.reports') }}" class="simple-tile"><div class="tile-emoji">📊</div><div class="tile-label">Reports</div></a>
  </div>

  <div class="today-strip">
    <div class="today-box"><div class="today-num">{{ $ordersToday }}</div><div class="today-lbl">Orders Today</div></div>
    <div class="today-box"><div class="today-num" style="color:var(--success);">{{ inr($salesToday) }}</div><div class="today-lbl">Today's Total</div></div>
  </div>

  @php
    $maxDaily = max(1, $dailySales->max('total'));
    $totalPay = max(1, array_sum($paymentTotals));
    $cashPct = round(($paymentTotals['Cash'] / $totalPay) * 100, 1);
    $upiPct = round(($paymentTotals['UPI'] / $totalPay) * 100, 1);
    $creditPct = max(0, 100 - $cashPct - $upiPct);
    $visitPct = $totalShops > 0 ? min(100, round(($visitedToday / $totalShops) * 100)) : 0;
  @endphp

  <div class="chart-card">
    <div class="chart-head">
      <span class="chart-title">7-Day Sales Trend</span>
      <span class="chart-sub">Confirmed Orders</span>
    </div>
    <div class="bar-chart">
      @foreach ($dailySales as $day)
        @php
          $pct = $day['total'] > 0 ? max(8, round(($day['total'] / $maxDaily) * 100)) : 0;
          $shortVal = $day['total'] >= 1000 ? '₹'.number_format($day['total'] / 1000, 1).'k' : ($day['total'] > 0 ? '₹'.(int) $day['total'] : '0');
        @endphp
        <div class="bar-col">
          <span class="bar-val">{{ $shortVal }}</span>
          <div class="bar-track">
            <div class="bar-fill {{ $day['is_today'] ? 'today' : '' }}" style="height: {{ $pct }}%;"></div>
          </div>
          <span class="bar-lbl {{ $day['is_today'] ? 'today' : '' }}">{{ $day['label'] }}</span>
        </div>
      @endforeach
    </div>
  </div>

  <div class="chart-card">
    <div class="chart-head">
      <span class="chart-title">Today's Breakdown</span>
      <span class="chart-sub">{{ $visitedToday }} / {{ $totalShops }} Shops Visited ({{ $visitPct }}%)</span>
    </div>
    <div class="visit-track">
      <div class="visit-fill" style="width: {{ $visitPct }}%;"></div>
    </div>
    <div class="stack-bar">
      @if (array_sum($paymentTotals) > 0)
        <div class="stack-seg" style="width: {{ $cashPct }}%; background: #16a34a;"></div>
        <div class="stack-seg" style="width: {{ $upiPct }}%; background: #2563eb;"></div>
        <div class="stack-seg" style="width: {{ $creditPct }}%; background: #f59e0b;"></div>
      @endif
    </div>
    <div class="legend-row">
      <div class="legend-item"><span class="legend-dot" style="background:#16a34a;"></span>Cash: {{ inr($paymentTotals['Cash']) }}</div>
      <div class="legend-item"><span class="legend-dot" style="background:#2563eb;"></span>UPI: {{ inr($paymentTotals['UPI']) }}</div>
      <div class="legend-item"><span class="legend-dot" style="background:#f59e0b;"></span>Credit: {{ inr($paymentTotals['Credit']) }}</div>
    </div>
  </div>

  <div class="section-header"><span class="section-title" style="font-size:15px;">Tap Shop to Order</span></div>
  <div style="display:flex; flex-direction:column; gap:10px;">
    @forelse ($shops as $shop)
      <div class="simple-shop-card">
        <div>
          <div class="simple-shop-name">{{ $shop->name }}</div>
          <div class="simple-shop-area">📍 {{ $shop->city }}</div>
        </div>
        <a href="{{ route('employee.orders.create', ['shop_id' => $shop->id]) }}" class="tap-order-btn">Order →</a>
      </div>
    @empty
      <div style="text-align:center; color:var(--text-muted); padding:16px;">No shops registered yet.</div>
    @endforelse
  </div>
</main>

@include('employee.partials.nav', ['active' => 'home'])

<div id="mobileDrawer" class="drawer-backdrop">
  <div class="drawer-panel">
    <div class="drawer-header">
      <img src="{{ asset('assets/logo.jpg') }}" alt="Kotha's Phani" class="drawer-logo" />
      <div>
        <div style="font-size:15px; font-weight:800;">{{ $employee->name }}</div>
        <div style="font-size:12px; opacity:0.85;">ID: {{ $employee->emp_code }}</div>
      </div>
    </div>
    <div class="drawer-links">
      <a href="{{ route('employee.home') }}" class="drawer-link active">🏠 Home</a>
      <a href="{{ route('employee.orders.create') }}" class="drawer-link">🛒 Take New Order</a>
      <a href="{{ route('employee.shops') }}" class="drawer-link">🏪 Retail Shops</a>
      <a href="{{ route('employee.collections') }}" class="drawer-link">💰 Collect Dues</a>
      <a href="{{ route('employee.history') }}" class="drawer-link">🧾 My Orders</a>
      <a href="{{ route('employee.reports') }}" class="drawer-link">📊 Item Sales Report</a>
      <a href="{{ route('employee.printer') }}" class="drawer-link">🖨️ Printer Setup</a>
    </div>
    <div class="drawer-footer">
      <form method="POST" action="{{ route('employee.logout') }}">
        @csrf
        <button class="drawer-link" style="color:var(--danger);" type="submit">🚪 Sign Out</button>
      </form>
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script>
  const drawer = document.getElementById('mobileDrawer');
  document.getElementById('openMenuBtn').addEventListener('click', () => drawer.classList.add('open'));
  drawer.addEventListener('click', (e) => { if (e.target === drawer) drawer.classList.remove('open'); });
</script>
@endpush
