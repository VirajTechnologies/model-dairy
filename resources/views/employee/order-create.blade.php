@extends('layouts.employee')
@section('title', "Create Order - Kotha's Phani")
@push('styles')
<style>
  .selected-shop-bar { background: var(--primary-soft); border: 1px solid #fecaca; border-radius: var(--radius-sm); padding: 10px 12px; display: flex; justify-content: space-between; align-items: center; }
  .product-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-sm); padding: 10px 12px; display: flex; justify-content: space-between; align-items: center; gap: 10px; }
  .prod-thumb { width: 48px; height: 48px; border-radius: 10px; object-fit: cover; flex-shrink: 0; border: 1px solid var(--border); }
  .qty-control { display: flex; align-items: center; gap: 6px; background: var(--bg); border-radius: 10px; padding: 4px; border: 1px solid var(--border); }
  .qty-btn { width: 28px; height: 28px; border-radius: 7px; border: none; background: #ffffff; color: var(--primary); font-size: 16px; font-weight: 800; cursor: pointer; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
  .qty-input { width: 36px; text-align: center; border: none; background: transparent; font-weight: 700; font-size: 14px; outline: none; }
  .cat-tabs { display: flex; flex-wrap: wrap; gap: 8px; flex-shrink: 0; }
  .cat-tab { flex: 1 1 auto; min-width: 72px; padding: 9px 10px; border-radius: 10px; border: 1.5px solid var(--border); background: var(--surface); font-size: 12.5px; font-weight: 700; color: var(--text-muted); cursor: pointer; text-align: center; }
  .cat-tab.active { background: var(--primary); color: #ffffff; border-color: var(--primary); }
  .cat-group-header { display: flex; justify-content: space-between; align-items: center; font-size: 12px; font-weight: 800; color: var(--primary); text-transform: uppercase; letter-spacing: 0.04em; padding: 4px 2px 2px; }
</style>
@endpush
@section('content')
<header class="app-bar">
  <div class="app-bar-left">
    <a href="{{ route('employee.orders.create') }}" class="back-btn">←</a>
    <div>
      <div class="app-title">New Order</div>
      <div class="app-subtitle">Select products &amp; quantities</div>
    </div>
  </div>
  <a href="{{ route('employee.printer') }}" class="printer-pill"><span class="printer-dot"></span>58mm</a>
</header>

<form method="POST" action="{{ route('employee.orders.cart') }}" id="orderForm" style="display:flex; flex-direction:column; flex:1; min-height:0;">
  @csrf
  <input type="hidden" name="shop_id" value="{{ $shop->id }}" />
  <main class="app-content">
    <div class="selected-shop-bar">
      <div>
        <div style="font-size:11px; color:var(--primary); font-weight:700; text-transform:uppercase;">Billing For Shop</div>
        <div style="font-size:14px; font-weight:700;">{{ $shop->name }}</div>
        <div style="font-size:11px; color:var(--text-muted);">{{ $shop->city }}</div>
      </div>
      <a href="{{ route('employee.orders.create') }}" class="btn btn-sm" style="background:#fff; color:var(--primary); border:1px solid #fecaca;">Change</a>
    </div>

    <div class="search-box"><span>🔍</span><input id="prodSearch" type="text" placeholder="Search products..." /></div>
    <div class="cat-tabs" id="catChips">
      <button type="button" class="cat-tab active" data-cat="All">All</button>
      @foreach ($categories as $category)
        <button type="button" class="cat-tab" data-cat="{{ $category->name }}">{{ $category->name }}</button>
      @endforeach
      @foreach ($extraCategories as $categoryName)
        <button type="button" class="cat-tab" data-cat="{{ $categoryName }}">{{ $categoryName }}</button>
      @endforeach
    </div>

    <div id="productList" style="display:flex; flex-direction:column; gap:10px;">
      @foreach ($categories as $category)
        @php $group = $products->where('category', $category->name); @endphp
        @if ($group->isNotEmpty())
          <div class="cat-group-header" data-cat="{{ $category->name }}"><span>{{ $category->name }}</span></div>
          @foreach ($group as $product)
            @php $qty = (int) ($quantities[$product->id] ?? 0); @endphp
            <div class="product-card" data-cat="{{ $product->category }}" data-search="{{ strtolower($product->name.' '.$product->unit) }}" data-price="{{ $product->price }}" data-id="{{ $product->id }}">
              <img class="prod-thumb" src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" />
              <div style="flex:1; min-width:0;">
                <div style="font-size:14px; font-weight:700;">{{ $product->name }}</div>
                <div style="font-size:12px; color:var(--text-muted);">{{ $product->unit }} • MRP {{ inr($product->mrp) }} • <strong>{{ inr($product->price) }}</strong></div>
                <div class="line-sub" style="font-size:11px; color:var(--success); font-weight:700; margin-top:3px; {{ $qty ? '' : 'display:none;' }}">Subtotal: {{ inr($qty * $product->price) }}</div>
              </div>
              <div class="qty-control">
                <button type="button" class="qty-btn" data-delta="-1">−</button>
                <input class="qty-input" type="number" min="0" name="qty[{{ $product->id }}]" value="{{ $qty }}" />
                <button type="button" class="qty-btn" data-delta="1">+</button>
              </div>
            </div>
          @endforeach
        @endif
      @endforeach
      @foreach ($extraCategories as $categoryName)
        @php $group = $products->where('category', $categoryName); @endphp
        @if ($group->isNotEmpty())
          <div class="cat-group-header" data-cat="{{ $categoryName }}"><span>{{ $categoryName }}</span></div>
          @foreach ($group as $product)
            @php $qty = (int) ($quantities[$product->id] ?? 0); @endphp
            <div class="product-card" data-cat="{{ $product->category }}" data-search="{{ strtolower($product->name.' '.$product->unit) }}" data-price="{{ $product->price }}" data-id="{{ $product->id }}">
              <img class="prod-thumb" src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" />
              <div style="flex:1; min-width:0;">
                <div style="font-size:14px; font-weight:700;">{{ $product->name }}</div>
                <div style="font-size:12px; color:var(--text-muted);">{{ $product->unit }} • MRP {{ inr($product->mrp) }} • <strong>{{ inr($product->price) }}</strong></div>
                <div class="line-sub" style="font-size:11px; color:var(--success); font-weight:700; margin-top:3px; {{ $qty ? '' : 'display:none;' }}">Subtotal: {{ inr($qty * $product->price) }}</div>
              </div>
              <div class="qty-control">
                <button type="button" class="qty-btn" data-delta="-1">−</button>
                <input class="qty-input" type="number" min="0" name="qty[{{ $product->id }}]" value="{{ $qty }}" />
                <button type="button" class="qty-btn" data-delta="1">+</button>
              </div>
            </div>
          @endforeach
        @endif
      @endforeach
    </div>
  </main>

  <div class="cart-bar">
    <div class="cart-meta">
      <span class="cart-count" id="cartCount">0 products • 0 units</span>
      <span class="cart-total" id="cartTotal">₹0</span>
    </div>
    <button type="submit" class="btn btn-success">Review &amp; Print →</button>
  </div>
</form>
@endsection
@push('scripts')
<script>
  const searchEl = document.getElementById('prodSearch');
  let activeCat = 'All';

  function formatINR(n) { return '₹' + Number(n || 0).toLocaleString('en-IN'); }

  function updateSummary() {
    let itemTypes = 0, totalUnits = 0, totalAmount = 0;
    document.querySelectorAll('.product-card').forEach(function (card) {
      const qty = parseInt(card.querySelector('.qty-input').value || '0', 10);
      const price = parseFloat(card.dataset.price);
      const sub = card.querySelector('.line-sub');
      if (qty > 0) {
        itemTypes++; totalUnits += qty; totalAmount += qty * price;
        sub.style.display = '';
        sub.textContent = 'Subtotal: ' + formatINR(qty * price);
      } else {
        sub.style.display = 'none';
      }
    });
    document.getElementById('cartCount').textContent = itemTypes + ' products • ' + totalUnits + ' units';
    document.getElementById('cartTotal').textContent = formatINR(totalAmount);
  }

  function filterProducts() {
    const q = searchEl.value.toLowerCase();
    document.querySelectorAll('.product-card, .cat-group-header').forEach(function (el) {
      if (el.classList.contains('cat-group-header')) {
        el.style.display = (activeCat === 'All' || activeCat === el.dataset.cat) ? '' : 'none';
        return;
      }
      const matchCat = activeCat === 'All' || el.dataset.cat === activeCat;
      const matchQ = el.dataset.search.includes(q);
      el.style.display = matchCat && matchQ ? '' : 'none';
    });
  }

  document.getElementById('productList').addEventListener('click', function (e) {
    const btn = e.target.closest('.qty-btn');
    if (!btn) return;
    const input = btn.parentElement.querySelector('.qty-input');
    input.value = Math.max(0, parseInt(input.value || '0', 10) + parseInt(btn.dataset.delta, 10));
    updateSummary();
  });
  document.getElementById('productList').addEventListener('change', function (e) {
    if (e.target.classList.contains('qty-input')) {
      e.target.value = Math.max(0, parseInt(e.target.value || '0', 10));
      updateSummary();
    }
  });
  document.getElementById('catChips').addEventListener('click', function (e) {
    const tab = e.target.closest('.cat-tab');
    if (!tab) return;
    document.querySelectorAll('.cat-tab').forEach(c => c.classList.remove('active'));
    tab.classList.add('active');
    activeCat = tab.dataset.cat;
    filterProducts();
  });
  searchEl.addEventListener('input', filterProducts);
  document.getElementById('orderForm').addEventListener('submit', function (e) {
    const hasQty = Array.from(document.querySelectorAll('.qty-input')).some(i => parseInt(i.value || '0', 10) > 0);
    if (!hasQty) { e.preventDefault(); showToast('Add at least one product quantity.'); }
  });
  updateSummary();
</script>
@endpush
