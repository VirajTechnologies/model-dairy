@extends('layouts.employee')
@section('title', "Order History - Kotha's Phani")
@push('styles')
<style>
  .order-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 14px; box-shadow: var(--shadow); display: flex; flex-direction: column; gap: 8px; }
  .order-top, .order-bottom { display: flex; justify-content: space-between; align-items: center; }
  .order-bottom { padding-top: 8px; border-top: 1px solid var(--border); }
  .order-modal-backdrop { position: fixed; inset: 0; background: rgba(15, 23, 42, 0.55); display: none; align-items: center; justify-content: center; padding: 16px; z-index: 999; }
  .order-modal-backdrop.open { display: flex; }
  .order-modal { background: #ffffff; border-radius: 16px; width: 100%; max-width: 390px; max-height: 85vh; display: flex; flex-direction: column; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.22); overflow: hidden; }
  .order-modal-header { padding: 14px 16px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; }
  .order-modal-body { padding: 14px 16px; overflow-y: auto; display: flex; flex-direction: column; gap: 10px; }
  .order-modal-footer { padding: 12px 16px; border-top: 1px solid var(--border); display: flex; gap: 8px; }
</style>
@endpush
@section('content')
<header class="app-bar">
  <div class="app-bar-left">
    <a href="{{ route('employee.home') }}" class="back-btn">←</a>
    <div>
      <div class="app-title">Order History</div>
      <div class="app-subtitle">{{ $historyFrom->format('d M Y') }} – {{ $historyTo->format('d M Y') }} • Transactions &amp; Reprints</div>
    </div>
  </div>
  <a href="{{ route('employee.printer') }}" class="printer-pill"><span class="printer-dot"></span>MTP-II</a>
</header>
<main class="app-content">
  <div class="search-box"><span>🔍</span><input id="historySearch" type="text" value="{{ $shopFilter }}" placeholder="Search receipt # or shop name..." /></div>
  <div id="ordersList" style="display:flex; flex-direction:column; gap:10px;">
    @php $orderDetailsMap = []; @endphp
    @forelse ($orders as $order)
      @php
        $orderDetailsMap[$order->id] = [
          'receipt_no' => $order->receipt_no,
          'date' => $order->created_at->format('d M Y, h:i A'),
          'payment_mode' => $order->payment_mode,
          'status' => $order->status,
          'shop_name' => $order->shop->name,
          'shop_meta' => $order->shop->city . ($order->shop->phone ? ' • ' . $order->shop->phone : ''),
          'units_count' => (int) $order->units_count,
          'total' => inr($order->total, 2),
          'receipt_url' => route('employee.receipts.show', $order),
          'edit_url' => route('employee.orders.edit', $order),
          'void_url' => route('employee.orders.void', $order),
          'items' => $order->items->map(fn ($item) => [
            'name' => $item->product_name,
            'qty' => (int) $item->qty,
            'rate' => inr($item->rate),
            'amount' => inr($item->amount),
          ])->values(),
        ];
      @endphp
      <div class="order-card" data-search="{{ strtolower($order->receipt_no.' '.$order->shop->name) }}">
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
          <div style="display:flex; gap:6px; align-items:center;">
            <button type="button" class="btn btn-soft btn-sm" onclick="openOrderModal({{ $order->id }})" title="View Order Details" aria-label="View Order Details" style="display:inline-flex; align-items:center; justify-content:center;">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
            @if ($order->status !== 'Voided')
              <a href="{{ route('employee.orders.edit', $order) }}" class="btn btn-soft btn-sm" title="Edit Order" aria-label="Edit Order">✏️</a>
            @endif
            <a href="{{ route('employee.receipts.show', $order) }}" class="btn btn-soft btn-sm" title="View / Reprint" aria-label="View / Reprint">🖨️</a>
          </div>
        </div>
      </div>
    @empty
      <div class="card" style="text-align:center; color:var(--text-muted); font-size:13px;">
        No orders in this period.
      </div>
    @endforelse
  </div>
</main>
@include('employee.partials.nav', ['active' => 'history'])

<div id="orderDetailModal" class="order-modal-backdrop" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.55); align-items:center; justify-content:center; padding:16px; z-index:9999;">
  <div class="order-modal">
    <div class="order-modal-header">
      <div>
        <div id="mReceiptNo" style="font-size:15px; font-weight:800; color:var(--primary);"></div>
        <div id="mOrderDate" style="font-size:11.5px; color:var(--text-muted);"></div>
      </div>
      <button type="button" id="closeOrderModal" class="btn btn-soft btn-sm" aria-label="Close">✕</button>
    </div>
    <div class="order-modal-body">
      <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
        <div>
          <div id="mShopName" style="font-size:14px; font-weight:800;"></div>
          <div id="mShopMeta" style="font-size:12px; color:var(--text-muted);"></div>
        </div>
        <span id="mPaymentBadge" class="badge badge-primary"></span>
      </div>
      <div id="mItemsList" style="border-top:1px solid var(--border); border-bottom:1px solid var(--border); padding:8px 0; display:flex; flex-direction:column; gap:8px;"></div>
      <div style="display:flex; justify-content:space-between; font-size:12px; color:var(--text-muted);">
        <span>Total Units</span>
        <strong id="mUnitsCount"></strong>
      </div>
      <div style="display:flex; justify-content:space-between; font-size:16px; font-weight:800;">
        <span>Grand Total</span>
        <span id="mOrderTotal" style="color:var(--primary);"></span>
      </div>
    </div>
    <div class="order-modal-footer" style="flex-wrap:wrap;">
      <a id="mEditLink" href="#" class="btn btn-outline" style="flex:1;">✏️ Edit</a>
      <form id="mVoidForm" method="POST" action="#" style="flex:1;" onsubmit="return confirm('Cancel this order?');">
        @csrf
        <button type="submit" class="btn btn-outline btn-block" style="border-color:var(--danger); color:var(--danger);">Cancel Order</button>
      </form>
      <a id="mPrintLink" href="#" class="btn btn-primary" style="flex:1 1 100%;">🖨️ Print Receipt</a>
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script>
  const searchEl = document.getElementById('historySearch');
  function render() {
    const q = searchEl.value.toLowerCase();
    document.querySelectorAll('.order-card').forEach(function (el) {
      el.style.display = el.dataset.search.includes(q) ? '' : 'none';
    });
  }
  searchEl.addEventListener('input', render);
  render();

  const orderDetailsMap = @json($orderDetailsMap);
  const orderModal = document.getElementById('orderDetailModal');
  const orderItemsEl = document.getElementById('mItemsList');

  function closeOrderModal() {
    orderModal.style.display = 'none';
  }

  window.openOrderModal = function (orderId) {
    try {
      const data = orderDetailsMap[orderId] || orderDetailsMap[String(orderId)];
      if (!data) {
        if (typeof showToast === 'function') showToast('Order details not found');
        return;
      }

      document.getElementById('mReceiptNo').textContent = data.receipt_no + (data.status === 'Voided' ? ' (Voided)' : '');
      document.getElementById('mOrderDate').textContent = data.date;
      document.getElementById('mShopName').textContent = data.shop_name;
      document.getElementById('mShopMeta').textContent = data.shop_meta;
      document.getElementById('mPaymentBadge').textContent = data.payment_mode;
      document.getElementById('mUnitsCount').textContent = data.units_count;
      document.getElementById('mOrderTotal').textContent = data.total;
      document.getElementById('mPrintLink').href = data.receipt_url;
      const editLink = document.getElementById('mEditLink');
      const voidForm = document.getElementById('mVoidForm');
      const isVoided = data.status === 'Voided';
      editLink.style.display = isVoided ? 'none' : '';
      voidForm.style.display = isVoided ? 'none' : '';
      editLink.href = data.edit_url;
      voidForm.action = data.void_url;

      orderItemsEl.innerHTML = '';
      (data.items || []).forEach((item) => {
        const row = document.createElement('div');
        row.style.cssText = 'display:flex; justify-content:space-between; align-items:center; gap:8px; font-size:13px;';

        const left = document.createElement('div');
        const nameDiv = document.createElement('div');
        nameDiv.style.fontWeight = '700';
        nameDiv.textContent = item.name;

        const subDiv = document.createElement('div');
        subDiv.style.cssText = 'font-size:11.5px; color:var(--text-muted);';
        subDiv.textContent = item.qty + ' × ' + item.rate;

        left.appendChild(nameDiv);
        left.appendChild(subDiv);

        const amtStrong = document.createElement('strong');
        amtStrong.textContent = item.amount;

        row.appendChild(left);
        row.appendChild(amtStrong);
        orderItemsEl.appendChild(row);
      });

      orderModal.style.display = 'flex';
    } catch (err) {
      if (typeof showToast === 'function') showToast('Error: ' + err.message);
    }
  };

  document.getElementById('closeOrderModal').addEventListener('click', closeOrderModal);
  orderModal.addEventListener('click', (e) => { if (e.target === orderModal) closeOrderModal(); });
</script>
@endpush
