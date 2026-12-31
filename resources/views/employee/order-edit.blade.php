@extends('layouts.employee')
@section('title', "Edit Order - Kotha's Phani")
@push('styles')
<style>
  .selected-shop-bar { background: var(--primary-soft); border: 1px solid #fecaca; border-radius: var(--radius-sm); padding: 10px 12px; display: flex; justify-content: space-between; align-items: center; }
  .product-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-sm); padding: 10px 12px; display: flex; justify-content: space-between; align-items: center; gap: 10px; }
  .prod-thumb { width: 48px; height: 48px; border-radius: 10px; object-fit: cover; flex-shrink: 0; border: 1px solid var(--border); }
  .qty-control { display: flex; align-items: center; gap: 6px; background: var(--bg); border-radius: 10px; padding: 4px; border: 1px solid var(--border); }
  .qty-btn { width: 28px; height: 28px; border-radius: 7px; border: none; background: #ffffff; color: var(--primary); font-size: 16px; font-weight: 800; cursor: pointer; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
  .qty-input { width: 36px; text-align: center; border: none; background: transparent; font-weight: 700; font-size: 14px; outline: none; }
</style>
@endpush
@section('content')
<header class="app-bar">
  <div class="app-bar-left">
    <a href="{{ route('employee.history') }}" class="back-btn">←</a>
    <div>
      <div class="app-title">Edit Order #{{ $order->receipt_no }}</div>
      <div class="app-subtitle">Update items, quantities, or payment</div>
    </div>
  </div>
</header>

<form method="POST" action="{{ route('employee.orders.update', $order) }}" id="editOrderForm" style="display:flex; flex-direction:column; flex:1; min-height:0;">
  @csrf
  @method('PUT')
  <main class="app-content">
    <div class="selected-shop-bar">
      <div>
        <div style="font-size:11px; color:var(--primary); font-weight:700; text-transform:uppercase;">Vendor</div>
        <div style="font-size:14px; font-weight:700;">{{ $shop->name }}</div>
        <div style="font-size:11px; color:var(--text-muted);">{{ $shop->city }}</div>
      </div>
      <span class="badge badge-primary">#{{ $order->receipt_no }}</span>
    </div>

    <div class="card" style="padding:12px;">
      <label class="form-label" style="margin-bottom:6px;">Payment Mode *</label>
      <select name="payment_mode" class="form-control" required>
        <option value="Cash" {{ $order->payment_mode === 'Cash' ? 'selected' : '' }}>Cash</option>
        <option value="UPI" {{ $order->payment_mode === 'UPI' ? 'selected' : '' }}>UPI</option>
        <option value="Credit" {{ $order->payment_mode === 'Credit' ? 'selected' : '' }}>Credit</option>
      </select>
    </div>

    <div class="search-box"><span>🔍</span><input id="editProdSearch" type="text" placeholder="Search products..." /></div>

    <div id="editProductList" style="display:flex; flex-direction:column; gap:10px;">
      @foreach ($products as $product)
        @php $qty = (int) ($quantities[$product->id] ?? 0); @endphp
        <div class="product-card" data-search="{{ strtolower($product->name.' '.$product->unit) }}" data-price="{{ $product->price }}">
          <div style="display:flex; align-items:center; gap:10px; min-width:0;">
            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="prod-thumb" />
            <div style="min-width:0;">
              <div style="font-size:13.5px; font-weight:700;">{{ $product->name }}</div>
              <div style="font-size:11.5px; color:var(--text-muted);">{{ $product->unit }} • <strong>{{ inr($product->price) }}</strong></div>
            </div>
          </div>
          <div class="qty-control">
            <button type="button" class="qty-btn js-minus">−</button>
            <input type="number" min="0" name="qty[{{ $product->id }}]" value="{{ $qty }}" class="qty-input js-qty" />
            <button type="button" class="qty-btn js-plus">+</button>
          </div>
        </div>
      @endforeach
    </div>
  </main>

  <div class="cart-bar">
    <div class="cart-meta">
      <span class="cart-count" id="editCartSummary">0 items selected</span>
      <span class="cart-total" id="editCartTotal">₹0</span>
    </div>
    <button type="submit" class="btn btn-primary">Save Changes →</button>
  </div>
</form>
@endsection
@push('scripts')
<script>
  (function () {
    const searchEl = document.getElementById('editProdSearch');
    const cards = document.querySelectorAll('#editProductList .product-card');

    function updateTotals() {
      let items = 0;
      let total = 0;
      cards.forEach((card) => {
        const qty = Math.max(0, parseInt(card.querySelector('.js-qty').value || '0', 10));
        const price = parseFloat(card.dataset.price || '0');
        if (qty > 0) {
          items++;
          total += qty * price;
        }
      });
      document.getElementById('editCartSummary').textContent = items + ' items selected';
      document.getElementById('editCartTotal').textContent = '₹' + Math.round(total).toLocaleString('en-IN');
    }

    document.getElementById('editProductList').addEventListener('click', (e) => {
      const plus = e.target.closest('.js-plus');
      const minus = e.target.closest('.js-minus');
      if (!plus && !minus) return;
      const card = e.target.closest('.product-card');
      const inp = card.querySelector('.js-qty');
      let val = Math.max(0, parseInt(inp.value || '0', 10));
      inp.value = plus ? val + 1 : Math.max(0, val - 1);
      updateTotals();
    });

    document.getElementById('editProductList').addEventListener('input', (e) => {
      if (e.target.classList.contains('js-qty')) updateTotals();
    });

    searchEl.addEventListener('input', () => {
      const q = searchEl.value.trim().toLowerCase();
      cards.forEach((card) => {
        card.style.display = card.dataset.search.includes(q) ? '' : 'none';
      });
    });

    updateTotals();
  })();
</script>
@endpush
