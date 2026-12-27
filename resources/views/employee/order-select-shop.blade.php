@extends('layouts.employee')
@section('title', "Select Shop - Kotha's Phani")
@push('styles')
<style>
  .shop-pick { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 14px; box-shadow: var(--shadow); display: flex; justify-content: space-between; align-items: center; gap: 10px; text-decoration: none; color: inherit; }
  .shop-pick-name { font-size: 15px; font-weight: 800; }
  .shop-pick-meta { font-size: 12px; color: var(--text-muted); margin-top: 3px; }
  .tap-order-btn { background: var(--primary); color: #ffffff; padding: 10px 16px; border-radius: 10px; font-size: 14px; font-weight: 800; text-decoration: none; white-space: nowrap; }
</style>
@endpush
@section('content')
<header class="app-bar">
  <div class="app-bar-left">
    <a href="{{ route('employee.home') }}" class="back-btn">←</a>
    <div>
      <div class="app-title">Select Shop</div>
      <div class="app-subtitle">Choose a shop to start billing</div>
    </div>
  </div>
  <a href="{{ route('employee.shops', ['new' => 1]) }}" class="btn btn-sm" style="background:#fff; color:var(--primary);">+ New</a>
</header>
<main class="app-content">
  <div class="search-box"><span>🔍</span><input id="shopSearch" type="text" placeholder="Search by shop name, city, phone..." /></div>
  <div id="shopPickList" style="display:flex; flex-direction:column; gap:10px;">
    @foreach ($shops as $shop)
      <a href="{{ route('employee.orders.create', ['shop_id' => $shop->id]) }}" class="shop-pick" data-search="{{ strtolower($shop->name.' '.$shop->city.' '.$shop->address.' '.$shop->owner.' '.$shop->phone.' '.$shop->shop_code) }}">
        <div>
          <div class="shop-pick-name">{{ $shop->name }}</div>
          <div class="shop-pick-meta">{{ $shop->shop_code }} • {{ $shop->city }} • {{ $shop->phone }}</div>
          @if ((float) $shop->credit_due > 0)
            <div class="shop-pick-meta" style="color:var(--warning); font-weight:700;">Due: {{ inr($shop->credit_due) }}</div>
          @endif
        </div>
        <span class="tap-order-btn" style="background:var(--primary);">Select</span>
      </a>
    @endforeach
    <div id="shopPickEmpty" style="display:none; text-align:center; color:var(--text-muted); padding:16px;">No matching shops.</div>
  </div>
</main>
@include('employee.partials.nav', ['active' => 'shops'])
@endsection
@push('scripts')
<script>
  const searchInput = document.getElementById('shopSearch');
  const empty = document.getElementById('shopPickEmpty');
  searchInput.addEventListener('input', function () {
    const q = searchInput.value.toLowerCase();
    let visible = 0;
    document.querySelectorAll('.shop-pick').forEach(function (el) {
      const show = el.dataset.search.includes(q);
      el.style.display = show ? '' : 'none';
      if (show) visible++;
    });
    empty.style.display = visible ? 'none' : 'block';
  });
</script>
@endpush
