@extends('layouts.employee')
@section('title', "Credit Collection - Kotha's Phani")
@push('styles')
<style>
  .due-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 14px; box-shadow: var(--shadow); }
  .due-amount { font-size: 18px; font-weight: 800; color: var(--warning); }
</style>
@endpush
@section('content')
<header class="app-bar">
  <div class="app-bar-left">
    <a href="{{ route('employee.home') }}" class="back-btn">←</a>
    <div>
      <div class="app-title">Credit Collection</div>
      <div class="app-subtitle">Collect dues from retail shops</div>
    </div>
  </div>
</header>
<main class="app-content">
  <div class="card" style="display:flex; justify-content:space-between; align-items:center;">
    <div>
      <div style="font-size:12px; color:var(--text-muted); font-weight:700;">Total Pending Due</div>
      <div style="font-size:22px; font-weight:800;">{{ inr($totalDue) }}</div>
    </div>
    <span class="badge badge-warning">{{ $shops->count() }} shops</span>
  </div>

  @forelse ($shops as $shop)
    <div class="due-card">
      <div style="display:flex; justify-content:space-between; gap:8px;">
        <div>
          <div style="font-size:15px; font-weight:800;">{{ $shop->name }}</div>
          <div style="font-size:12px; color:var(--text-muted); margin-top:2px;">{{ $shop->city }} • {{ $shop->phone }}</div>
        </div>
        <div class="due-amount">{{ inr($shop->credit_due) }}</div>
      </div>
      <form method="POST" action="{{ route('employee.collections.store', $shop) }}" style="margin-top:12px;">
        @csrf
        <div class="form-group"><label class="form-label">Amount Collected (₹) *</label><input name="amount" class="form-control" type="number" min="1" max="{{ (float) $shop->credit_due }}" step="0.01" value="{{ (float) $shop->credit_due }}" required /></div>
        <div class="form-group"><label class="form-label">Payment Mode *</label>
          <select name="payment_mode" class="form-control" required>
            <option value="Cash">Cash</option>
            <option value="UPI">UPI</option>
          </select>
        </div>
        <div class="form-group"><label class="form-label">Notes</label><input name="notes" class="form-control" type="text" placeholder="UPI ref or remarks" /></div>
        <button class="btn btn-primary btn-block" type="submit">Collect Payment</button>
      </form>
    </div>
  @empty
    <div style="text-align:center; color:var(--text-muted); padding:24px 8px;">No pending dues.</div>
  @endforelse
</main>
@include('employee.partials.nav', ['active' => 'collections'])
@endsection
