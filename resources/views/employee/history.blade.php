@extends('layouts.employee')
@section('title', "Order History - Kotha's Phani")
@push('styles')
<style>
  .order-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 14px; box-shadow: var(--shadow); display: flex; flex-direction: column; gap: 8px; }
  .order-top, .order-bottom { display: flex; justify-content: space-between; align-items: center; }
  .order-bottom { padding-top: 8px; border-top: 1px solid var(--border); }
</style>
@endpush
@section('content')
<header class="app-bar">
  <div class="app-bar-left">
    <a href="{{ route('employee.home') }}" class="back-btn">←</a>
    <div>
      <div class="app-title">Order History</div>
      <div class="app-subtitle">Transactions &amp; Reprints</div>
    </div>
  </div>
  <a href="{{ route('employee.printer') }}" class="printer-pill"><span class="printer-dot"></span>MTP-II</a>
</header>
<main class="app-content">
  <div class="search-box"><span>🔍</span><input id="historySearch" type="text" value="{{ $shopFilter }}" placeholder="Search receipt # or shop name..." /></div>
  <div class="chip-row" id="dateChips">
    <button class="chip active" data-range="All">All Orders</button>
    <button class="chip" data-range="today">Today</button>
    <button class="chip" data-range="yesterday">Yesterday</button>
  </div>
  <div id="ordersList" style="display:flex; flex-direction:column; gap:10px;">
    @foreach ($orders as $order)
      <div class="order-card" data-search="{{ strtolower($order->receipt_no.' '.$order->shop->name) }}" data-day="{{ $order->created_at->isToday() ? 'today' : ($order->created_at->isYesterday() ? 'yesterday' : 'older') }}">
        <div class="order-top">
          <span style="font-size:12px; font-weight:800; color:var(--primary);">{{ $order->receipt_no }}</span>
          <span class="badge badge-primary">{{ $order->payment_mode }}</span>
        </div>
        <div>
          <div style="font-size:14px; font-weight:700;">{{ $order->shop->name }}</div>
          <div style="font-size:12px; color:var(--text-muted);">{{ $order->created_at->format('d M Y, h:i A') }} • {{ $order->shop->city }} @if($order->status === 'Voided') • Voided @endif</div>
        </div>
        <div class="order-bottom">
          <div>
            <div style="font-size:11px; color:var(--text-muted);">{{ $order->items_count }} Products</div>
            <div style="font-size:16px; font-weight:800;">{{ inr($order->total) }}</div>
          </div>
          <a href="{{ route('employee.receipts.show', $order) }}" class="btn btn-soft btn-sm" title="View / Reprint" aria-label="View / Reprint">🖨️</a>
        </div>
      </div>
    @endforeach
  </div>
</main>
@include('employee.partials.nav', ['active' => 'history'])
@endsection
@push('scripts')
<script>
  const searchEl = document.getElementById('historySearch');
  let dateFilter = 'All';
  function render() {
    const q = searchEl.value.toLowerCase();
    document.querySelectorAll('.order-card').forEach(function (el) {
      const matchDate = dateFilter === 'All' || el.dataset.day === dateFilter;
      const matchQ = el.dataset.search.includes(q);
      el.style.display = matchDate && matchQ ? '' : 'none';
    });
  }
  document.getElementById('dateChips').addEventListener('click', (e) => {
    if (!e.target.classList.contains('chip')) return;
    document.querySelectorAll('#dateChips .chip').forEach(c => c.classList.remove('active'));
    e.target.classList.add('active');
    dateFilter = e.target.dataset.range;
    render();
  });
  searchEl.addEventListener('input', render);
  render();
</script>
@endpush
