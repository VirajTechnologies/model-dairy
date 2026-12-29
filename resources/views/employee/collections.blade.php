@extends('layouts.employee')
@section('title', "Credit Collection - Kotha's Phani")
@push('styles')
<style>
  .due-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 14px; box-shadow: var(--shadow); }
  .due-summary { display: flex; justify-content: space-between; align-items: center; gap: 8px; cursor: pointer; user-select: none; }
  .due-amount { font-size: 17px; font-weight: 800; color: var(--warning); text-align: right; }
  .due-chevron { font-size: 11px; color: var(--text-muted); margin-top: 2px; transition: transform 0.2s ease; display: inline-block; }
  .due-card.open .due-chevron { transform: rotate(180deg); }
  .due-details { display: none; margin-top: 12px; padding-top: 12px; border-top: 1px solid var(--border); }
  .due-card.open .due-details { display: block; }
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
  <div class="search-box"><span>🔍</span><input id="collectionSearch" type="text" placeholder="Search vendor, location, or phone..." /></div>

  <div class="card" style="display:flex; justify-content:space-between; align-items:center;">
    <div>
      <div style="font-size:12px; color:var(--text-muted); font-weight:700;">Total Pending Due</div>
      <div style="font-size:22px; font-weight:800;">{{ inr($totalDue) }}</div>
    </div>
    <span class="badge badge-warning">{{ $shops->count() }} shops</span>
  </div>

  <div id="dueList" style="display:flex; flex-direction:column; gap:10px;">
    @forelse ($shops as $shop)
      <div class="due-card" data-search="{{ strtolower($shop->name.' '.$shop->city.' '.$shop->phone.' '.($shop->address ?? '')) }}">
        <div class="due-summary">
          <div>
            <div style="font-size:15px; font-weight:800;">{{ $shop->name }}</div>
            <div style="font-size:12px; color:var(--text-muted); margin-top:2px;">📍 {{ $shop->city }} • 📞 {{ $shop->phone }}</div>
          </div>
          <div style="text-align:right; flex-shrink:0;">
            <div class="due-amount">{{ inr($shop->credit_due) }}</div>
            <span class="due-chevron">▼</span>
          </div>
        </div>

        <div class="due-details">
          @if ($shop->address || $shop->last_paid_on)
            <div style="font-size:12px; color:var(--text-muted); margin-bottom:10px; display:flex; flex-direction:column; gap:3px;">
              @if ($shop->address)<div><strong>Address:</strong> {{ $shop->address }}</div>@endif
              @if ($shop->last_paid_on)<div><strong>Last Paid:</strong> {{ $shop->last_paid_on->format('d M Y') }}</div>@endif
            </div>
          @endif
          <form method="POST" action="{{ route('employee.collections.store', $shop) }}">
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
      </div>
    @empty
      <div style="text-align:center; color:var(--text-muted); padding:24px 8px;">No pending dues.</div>
    @endforelse
    <div id="noDueMatch" style="display:none; text-align:center; color:var(--text-muted); padding:20px 8px;">No matching vendors found.</div>
  </div>
</main>
@include('employee.partials.nav', ['active' => 'collections'])
@endsection
@push('scripts')
<script>
  (function () {
    const searchInput = document.getElementById('collectionSearch');
    const cards = document.querySelectorAll('#dueList .due-card');
    const noMatch = document.getElementById('noDueMatch');

    document.getElementById('dueList').addEventListener('click', function (e) {
      const summary = e.target.closest('.due-summary');
      if (!summary) return;
      summary.closest('.due-card').classList.toggle('open');
    });

    searchInput.addEventListener('input', function () {
      const q = searchInput.value.trim().toLowerCase();
      let visible = 0;
      cards.forEach(function (card) {
        const match = card.dataset.search.includes(q);
        card.style.display = match ? '' : 'none';
        if (match) visible++;
      });
      if (noMatch) {
        noMatch.style.display = cards.length > 0 && visible === 0 ? 'block' : 'none';
      }
    });
  })();
</script>
@endpush
