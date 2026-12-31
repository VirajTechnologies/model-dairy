@extends('layouts.employee')
@section('title', "Receipt & Print - Kotha's Phani")
@push('styles')
<style>
  .width-toggle { display: grid; grid-template-columns: 1fr 1fr; background: var(--border); padding: 3px; border-radius: 10px; gap: 4px; }
  .width-btn { padding: 7px; border: none; border-radius: 8px; font-size: 12px; font-weight: 700; background: transparent; color: var(--text-muted); cursor: pointer; }
  .width-btn.active { background: #ffffff; color: var(--primary); box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
  .print-banner { background: var(--success-soft); border: 1px solid #86efac; color: var(--success); padding: 10px 12px; border-radius: var(--radius-sm); font-size: 12px; font-weight: 700; display: flex; align-items: center; justify-content: space-between; }
</style>
@endpush
@section('content')
@php $paper = ($companySettings['paper_width'] ?? '58mm') === '80mm' ? 'w80' : 'w58'; @endphp
<header class="app-bar">
  <div class="app-bar-left">
    <a href="{{ route('employee.history') }}" class="back-btn">←</a>
    <div>
      <div class="app-title">{{ $order->status === 'Voided' ? 'Receipt Voided' : 'Order Confirmed' }}</div>
      <div class="app-subtitle">Receipt #{{ $order->receipt_no }}</div>
    </div>
  </div>
  <a href="{{ route('employee.printer') }}" class="printer-pill"><span class="printer-dot"></span>MTP-II</a>
</header>

<main class="app-content">
  <div class="print-banner" id="printStatusBanner">
    <span>✅ Order Saved &amp; Ready to Print</span>
    <span>BT Connected</span>
  </div>

  <div class="card" style="padding:10px 12px; display:flex; align-items:center; justify-content:space-between; gap:10px;">
    <span style="font-size:12px; font-weight:700;">Thermal Paper Size</span>
    <div class="width-toggle" style="width:150px;">
      <button class="width-btn {{ $paper === 'w58' ? 'active' : '' }}" id="btn58" type="button">58mm</button>
      <button class="width-btn {{ $paper === 'w80' ? 'active' : '' }}" id="btn80" type="button">80mm</button>
    </div>
  </div>

  <div class="receipt-paper {{ $paper }}" id="receiptPaper">
    <div class="receipt-center">
      <div style="font-size:15px; font-weight:800;">{{ $companySettings['company_name'] }}</div>
      <div>{{ $companySettings['tagline'] }}</div>
      <div>GSTIN: {{ $companySettings['gstin'] }}</div>
    </div>
    <div class="receipt-divider"></div>
    <div class="receipt-row"><span>Receipt:</span><strong>#{{ $order->receipt_no }}</strong></div>
    <div class="receipt-row"><span>Date:</span><span>{{ $order->created_at->format('d-M-Y H:i') }}</span></div>
    <div class="receipt-row"><span>Emp:</span><span>{{ $order->employee->name }}</span></div>
    <div class="receipt-divider"></div>
    <div><strong>Shop:</strong> {{ $order->shop->name }}</div>
    <div>{{ $order->shop->city }}</div>
    @if ($order->shop->address)
      <div>{{ $order->shop->address }}</div>
    @endif
    <div class="receipt-divider"></div>
    <div class="receipt-row" style="font-weight:700;">
      <span style="flex:2;">Item</span>
      <span style="width:28px; text-align:right;">Qty</span>
      <span style="width:36px; text-align:right;">Rate</span>
      <span style="width:46px; text-align:right;">Amt</span>
    </div>
    <div class="receipt-divider"></div>
    @foreach ($order->items as $item)
      <div class="receipt-row">
        <span style="flex:2;">{{ $item->product_name }}</span>
        <span style="width:28px; text-align:right;">{{ $item->qty }}</span>
        <span style="width:36px; text-align:right;">{{ (int) $item->rate }}</span>
        <span style="width:46px; text-align:right;">{{ (int) $item->amount }}</span>
      </div>
    @endforeach
    <div class="receipt-divider"></div>
    <div class="receipt-row"><span>Total Units:</span><span>{{ $order->units_count }}</span></div>
    @if ((float) $order->discount_amount > 0)
      <div class="receipt-row"><span>Discount ({{ (int) $order->discount_percent }}%):</span><span>-{{ inr($order->discount_amount, 2) }}</span></div>
    @endif
    <div class="receipt-row" style="font-size:14px; font-weight:800; margin-top:4px;">
      <span>GRAND TOTAL:</span>
      <span>{{ inr($order->total, 2) }}</span>
    </div>
    <div class="receipt-divider"></div>
    <div class="receipt-center">
      <div>Payment Mode: {{ strtoupper($order->payment_mode) }}</div>
      @if ($order->status === 'Voided')<div>VOIDED</div>@endif
      <div>{{ $companySettings['footer_note'] }}</div>
    </div>
  </div>

  <button id="printBtBtn" class="btn btn-primary btn-block" type="button">🖨️ Print Receipt via Bluetooth</button>
  <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
    <a href="{{ route('employee.orders.create') }}" class="btn btn-outline">+ New Order</a>
    <a href="{{ route('employee.home') }}" class="btn btn-soft">Back to Home</a>
  </div>
  @if ($order->status !== 'Voided')
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
      <a href="{{ route('employee.orders.edit', $order) }}" class="btn btn-outline">✏️ Edit Order</a>
      <form method="POST" action="{{ route('employee.orders.void', $order) }}" onsubmit="return confirm('Cancel this order?');">
        @csrf
        <button type="submit" class="btn btn-outline btn-block" style="border-color:var(--danger); color:var(--danger);">Cancel Order</button>
      </form>
    </div>
  @endif
</main>
@endsection
@push('scripts')
<script>
  (function () {
    const paper = document.getElementById('receiptPaper');
    const btn58 = document.getElementById('btn58');
    const btn80 = document.getElementById('btn80');
    const printBtn = document.getElementById('printBtBtn');
    const banner = document.getElementById('printStatusBanner');

    let currentWidth = BtPrinter.getPaperWidth(@json($companySettings['paper_width'] ?? '58mm'));

    function applyWidth(width) {
      currentWidth = width === '80mm' ? '80mm' : '58mm';
      paper.className = 'receipt-paper ' + (currentWidth === '80mm' ? 'w80' : 'w58');
      btn58.classList.toggle('active', currentWidth === '58mm');
      btn80.classList.toggle('active', currentWidth === '80mm');
      BtPrinter.setPaperWidth(currentWidth);
    }

    applyWidth(currentWidth);
    btn58.addEventListener('click', () => applyWidth('58mm'));
    btn80.addEventListener('click', () => applyWidth('80mm'));

    @php
      $receiptPayload = [
        'companyName' => $companySettings['company_name'] ?? "Kotha's Phani",
        'tagline' => $companySettings['tagline'] ?? '',
        'gstin' => $companySettings['gstin'] ?? '',
        'receiptNo' => $order->receipt_no,
        'date' => $order->created_at->format('d-M-Y H:i'),
        'employee' => $order->employee->name,
        'shopName' => $order->shop->name,
        'shopMeta' => $order->shop->city,
        'shopAddress' => $order->shop->address ?? '',
        'items' => $order->items->map(fn ($item) => [
          'name' => $item->product_name,
          'qty' => (int) $item->qty,
          'rate' => (int) $item->rate,
          'amount' => (int) $item->amount,
        ])->values(),
        'unitsCount' => (int) $order->units_count,
        'discountPercent' => (int) $order->discount_percent,
        'discountAmount' => (float) $order->discount_amount,
        'total' => (float) $order->total,
        'paymentMode' => strtoupper($order->payment_mode),
        'status' => $order->status,
        'footerNote' => $companySettings['footer_note'] ?? '',
      ];
    @endphp
    const receiptData = @json($receiptPayload);

    function updateBannerReady() {
      if (BtPrinter.shouldUseRawBt()) {
        banner.innerHTML = '<span>✅ Order Saved &amp; Ready</span><span>BT: RawBT Bridge</span>';
        return;
      }
      if (!BtPrinter.isSupported()) {
        banner.innerHTML = '<span>✅ Order Saved</span><span>System Print</span>';
        return;
      }
      const saved = BtPrinter.getSavedPrinter();
      if (BtPrinter.isConnected()) {
        const name = BtPrinter.getActiveDevice()?.name || saved?.name || 'Printer';
        banner.innerHTML = '<span>✅ Order Saved &amp; Ready</span><span>BT: ' + name + '</span>';
      } else if (saved) {
        banner.innerHTML = '<span>✅ Order Saved &amp; Ready</span><span>Saved: ' + saved.name + '</span>';
      } else {
        banner.innerHTML = '<span>✅ Order Saved &amp; Ready</span><span>Tap Print to Pair</span>';
      }
    }

    BtPrinter.tryReconnectSaved().finally(updateBannerReady);

    printBtn.addEventListener('click', async () => {
      if (!BtPrinter.shouldUseRawBt() && !BtPrinter.isSupported()) {
        showToast('Web Bluetooth requires HTTPS on Android Chrome. Opening browser print...');
        window.print();
        return;
      }

      printBtn.disabled = true;
      banner.innerHTML = '<span>⏳ Connecting &amp; Printing...</span><span>Sending ESC/POS</span>';
      try {
        const dev = await BtPrinter.printReceipt(receiptData, currentWidth);
        const devName = dev?.name || 'Bluetooth Printer';
        banner.innerHTML = '<span>🖨️ Printed Successfully!</span><span>' + devName + '</span>';
        showToast('Receipt #{{ $order->receipt_no }} printed!');
      } catch (err) {
        updateBannerReady();
        if (err && err.name === 'NotFoundError') {
          showToast('Printer selection cancelled');
        } else {
          showToast((err && err.message) ? err.message : 'Bluetooth print failed');
        }
      } finally {
        printBtn.disabled = false;
      }
    });
  })();
</script>
@endpush
