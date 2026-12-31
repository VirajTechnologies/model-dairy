@extends('layouts.employee')
@section('title', "Item Sales Report - Kotha's Phani")
@push('styles')
<style>
  .filter-strip { background: #ffffff; border: 1px solid var(--border); border-radius: 14px; padding: 10px 12px; display: flex; flex-direction: column; gap: 8px; box-shadow: var(--shadow); flex-shrink: 0; }
  .filter-row { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
  .filter-row-3 { display: grid; grid-template-columns: 1fr auto; gap: 8px; align-items: center; }
  .report-sheet { background: #ffffff; border: 1px solid var(--border); border-radius: 14px; overflow: hidden; box-shadow: var(--shadow); flex-shrink: 0; }
  .report-head { display: grid; grid-template-columns: 1fr 56px 76px; padding: 10px 12px; font-size: 12px; font-weight: 800; color: var(--text); border-bottom: 1px solid var(--border); background: #f8fafc; }
  .cat-bar { display: grid; grid-template-columns: 1fr 56px 76px; align-items: center; padding: 10px 12px; background: #f8fafc; border-bottom: 1px solid var(--border); cursor: pointer; font-weight: 800; font-size: 13px; }
  .cat-toggle { display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; border-radius: 6px; background: #e2e8f0; font-size: 11px; margin-right: 6px; transition: transform 0.2s ease; }
  .cat-group.collapsed .cat-toggle { transform: rotate(-90deg); }
  .cat-group.collapsed .cat-items { display: none; }
  .item-row { display: grid; grid-template-columns: 1fr 56px 76px; padding: 8px 12px; border-bottom: 1px solid var(--border); font-size: 13px; align-items: center; }
  .item-row:last-child { border-bottom: none; }
  .num-col { text-align: right; font-variant-numeric: tabular-nums; }
  .report-summary { padding: 12px; border-top: 2px solid var(--border); display: flex; flex-direction: column; gap: 6px; font-size: 13.5px; background: #ffffff; }
  .summary-row { display: flex; justify-content: space-between; align-items: center; }
</style>
@endpush
@section('content')
<header class="app-bar">
  <div class="app-bar-left">
    <a href="{{ route('employee.home') }}" class="back-btn">←</a>
    <div>
      <div class="app-title">Item Sales Report</div>
      <div class="app-subtitle">{{ \Carbon\Carbon::parse($from)->format('d-M-Y') }} @if($from !== $to) to {{ \Carbon\Carbon::parse($to)->format('d-M-Y') }} @endif</div>
    </div>
  </div>
</header>

<main class="app-content">
  <form method="GET" action="{{ route('employee.reports') }}" class="filter-strip">
    <div class="filter-row">
      <input type="date" name="from" value="{{ $from }}" class="form-control" style="padding:8px 10px; font-size:12.5px;" />
      <input type="date" name="to" value="{{ $to }}" class="form-control" style="padding:8px 10px; font-size:12.5px;" />
    </div>
    <div class="filter-row-3">
      <select name="payment" class="form-control" style="padding:8px 10px; font-size:12.5px;">
        <option value="All" {{ $payment === 'All' ? 'selected' : '' }}>All Payment Types</option>
        <option value="Cash" {{ $payment === 'Cash' ? 'selected' : '' }}>Cash</option>
        <option value="UPI" {{ $payment === 'UPI' ? 'selected' : '' }}>UPI</option>
        <option value="Credit" {{ $payment === 'Credit' ? 'selected' : '' }}>Credit</option>
      </select>
      <button type="submit" class="btn btn-primary btn-sm" style="padding:9px 14px;">Apply</button>
    </div>
  </form>

  <div class="report-sheet">
    <div class="report-head">
      <span>Item Name</span>
      <span class="num-col">Qty</span>
      <span class="num-col">Rate</span>
    </div>

    @forelse ($categories as $cat)
      <div class="cat-group">
        <div class="cat-bar" onclick="this.closest('.cat-group').classList.toggle('collapsed')">
          <span><span class="cat-toggle">↓</span>{{ $cat['name'] }}</span>
          <span class="num-col">{{ $cat['qty'] }}</span>
          <span class="num-col" style="font-size:11.5px; color:var(--text-muted);">{{ number_format($cat['amount'], 2) }}</span>
        </div>
        <div class="cat-items">
          @foreach ($cat['items'] as $item)
            <div class="item-row">
              <span>{{ $item['name'] }}</span>
              <span class="num-col">{{ $item['qty'] }}</span>
              <span class="num-col">{{ number_format($item['rate'], 2) }}</span>
            </div>
          @endforeach
        </div>
      </div>
    @empty
      <div style="padding:24px 12px; text-align:center; color:var(--text-muted); font-size:13px;">
        No sales found for this date range.
      </div>
    @endforelse

    <div class="report-summary">
      <div class="summary-row" style="font-weight:800; font-size:14.5px;">
        <span>Grand Total ({{ $totalQty }} qty)</span>
        <span style="color:var(--primary);">{{ number_format($grandTotal, 2) }}</span>
      </div>
      <div class="summary-row" style="font-size:12.5px;">
        <strong>Payment Type</strong>
        <span style="color:var(--text-muted);">
          @if ($payment !== 'All')
            {{ $payment }}
          @elseif (!empty($paymentTotals))
            @foreach ($paymentTotals as $mode => $amt)
              {{ $mode }}: {{ inr($amt) }}@if(!$loop->last) • @endif
            @endforeach
          @else
            —
          @endif
        </span>
      </div>
    </div>
  </div>

  <button type="button" onclick="window.print()" class="btn btn-outline btn-block">🖨️ Print Report</button>
</main>

@include('employee.partials.nav', ['active' => 'reports'])
@endsection