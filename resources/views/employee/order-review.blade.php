@extends('layouts.employee')
@section('title', "Review Order - Kotha's Phani")
@section('content')
<header class="app-bar">
  <div class="app-bar-left">
    <a href="{{ route('employee.orders.create', ['shop_id' => $shop->id]) }}" class="back-btn">←</a>
    <div>
      <div class="app-title">Review Order</div>
      <div class="app-subtitle">{{ $shop->name }}</div>
    </div>
  </div>
</header>
<main class="app-content">
  <div class="card" style="display:flex; justify-content:space-between; align-items:center; gap:10px;">
    <div>
      <div style="font-size:11px; color:var(--text-muted); text-transform:uppercase; font-weight:700;">Selected Vendor</div>
      <div style="font-size:15px; font-weight:800;">{{ $shop->name }}</div>
      @if ($shop->city || $shop->phone)
        <div style="font-size:12px; color:var(--text-muted);">{{ $shop->city }}@if($shop->city && $shop->phone) • @endif{{ $shop->phone }}</div>
      @endif
    </div>
    <a href="{{ route('employee.orders.create') }}" class="btn btn-soft btn-sm">Change</a>
  </div>
  <div class="card">
    @foreach ($summary['lines'] as $line)
      <div style="display:flex; justify-content:space-between; gap:8px; padding:8px 0; border-bottom:1px solid var(--border);">
        <div>
          <div style="font-weight:700;">{{ $line['product']->name }}</div>
          <div style="font-size:12px; color:var(--text-muted);">{{ $line['qty'] }} × {{ inr($line['rate']) }}</div>
        </div>
        <strong>{{ inr($line['amount']) }}</strong>
      </div>
    @endforeach
    <div style="display:flex; justify-content:space-between; font-size:18px; font-weight:800; margin-top:10px;"><span>Total</span><span>{{ inr($summary['total']) }}</span></div>
  </div>

  <form method="POST" action="{{ route('employee.orders.store') }}" class="card">
    @csrf
    <div class="form-group">
      <label class="form-label">Payment Mode *</label>
      <select name="payment_mode" class="form-control" required>
        <option value="Cash">Cash</option>
        <option value="UPI">UPI</option>
        <option value="Credit">Credit</option>
      </select>
    </div>
    @if ((float) $shop->credit_due > 0)
      <div style="font-size:12px; color:var(--warning); margin-bottom:10px;">Current credit due: {{ inr($shop->credit_due) }}</div>
    @endif
    <button class="btn btn-primary btn-block" type="submit">Confirm Order &amp; Generate Receipt</button>
  </form>

  <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
    <a href="{{ route('employee.orders.create', ['shop_id' => $shop->id]) }}" class="btn btn-outline">Edit Order</a>
    <form method="POST" action="{{ route('employee.orders.cancel') }}" onsubmit="return confirm('Cancel this order?');">
      @csrf
      <button type="submit" class="btn btn-outline btn-block" style="border-color:var(--danger); color:var(--danger);">Cancel Order</button>
    </form>
  </div>
</main>
@endsection
