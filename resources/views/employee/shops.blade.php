@extends('layouts.employee')
@section('title', "Retail Shops - Kotha's Phani")
@push('styles')
<style>
  .shop-item { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 14px; box-shadow: var(--shadow); }
  .shop-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; }
  .shop-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 12px; }
  .shop-actions.has-edit { grid-template-columns: 1fr 1fr 1fr; }
</style>
@endpush
@section('content')
<header class="app-bar">
  <div class="app-bar-left">
    <a href="{{ route('employee.home') }}" class="back-btn">←</a>
    <div>
      <div class="app-title">Retail Shops</div>
      <div class="app-subtitle">Search, edit, or register shop</div>
    </div>
  </div>
  <button id="openAddShop" class="btn btn-sm" style="background:#fff; color:var(--primary);">+ Register</button>
</header>

<main class="app-content">
  <div class="search-box"><span>🔍</span><input id="shopSearch" type="text" placeholder="Search by shop name, owner, phone..." /></div>
  <div class="chip-row" id="shopChips">
    <button class="chip active" data-filter="All">All Shops</button>
    <button class="chip" data-filter="Pending">Pending Visit</button>
    <button class="chip" data-filter="Visited">Visited Today</button>
  </div>
  <div id="shopsContainer" style="display:flex; flex-direction:column; gap:10px;">
    @foreach ($shops as $shop)
      <div class="shop-item" data-status="{{ $shop->visit_status }}" data-search="{{ strtolower($shop->name.' '.$shop->city.' '.$shop->address.' '.$shop->owner.' '.$shop->phone.' '.($shop->employee->username ?? '')) }}">
        <div class="shop-top">
          <div>
            <div style="font-size:15px; font-weight:700;">{{ $shop->name }}</div>
            <div style="font-size:12px; color:var(--text-muted); margin-top:2px;">👤 {{ $shop->owner }} • 📞 {{ $shop->phone }}</div>
            <div style="font-size:12px; color:var(--text-muted); margin-top:2px;">📍 {{ $shop->city }} • {{ $shop->address }} ({{ $shop->shop_code }})</div>
            <div style="font-size:12px; color:var(--primary); font-weight:700; margin-top:2px;">Saved by: {{ $shop->employee?->username ?: 'All logins' }}</div>
            @if ((float) $shop->credit_due > 0)
              <div style="font-size:12px; color:var(--warning); font-weight:700; margin-top:2px;">Due: {{ inr($shop->credit_due) }}</div>
            @endif
          </div>
          <span class="badge {{ $shop->visit_status === 'Visited' ? 'badge-success' : 'badge-warning' }}">{{ $shop->visit_status }}</span>
        </div>
        <div class="shop-actions {{ $shop->employee_id ? '' : 'has-edit' }}">
          @if (! $shop->employee_id)
            <button
              type="button"
              class="btn btn-soft btn-sm edit-shop-btn"
              data-id="{{ $shop->id }}"
              data-action="{{ route('employee.shops.update', $shop) }}"
              data-name="{{ $shop->name }}"
              data-owner="{{ $shop->owner }}"
              data-phone="{{ $shop->phone }}"
              data-city="{{ $shop->city }}"
              data-address="{{ $shop->address }}"
            >Edit</button>
          @endif
          <a href="{{ route('employee.history', ['shop' => $shop->name]) }}" class="btn btn-soft btn-sm">Last: {{ $shop->last_order_label }}</a>
          <a href="{{ route('employee.orders.create', ['shop_id' => $shop->id]) }}" class="btn btn-primary btn-sm">+ Order</a>
        </div>
      </div>
    @endforeach
  </div>
</main>

@include('employee.partials.nav', ['active' => 'shops'])

<div id="addShopModal" class="modal-backdrop {{ $openRegister ? 'open' : '' }}">
  <div class="modal-sheet">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
      <h3 style="font-size:16px; font-weight:700;">Register New Retail Shop</h3>
      <button id="closeAddShop" type="button" style="background:none; border:none; font-size:20px; cursor:pointer;">✕</button>
    </div>
    <form method="POST" action="{{ route('employee.shops.store') }}">
      @csrf
      @if ($errors->any() && ! old('editing_shop_id'))
        <div style="color:#b91c1c; font-size:12px; font-weight:700; margin-bottom:10px;">{{ $errors->first() }}</div>
      @endif
      <div class="form-group"><label class="form-label">Shop Name *</label><input name="name" class="form-control" type="text" value="{{ old('editing_shop_id') ? '' : old('name') }}" required /></div>
      <div class="form-group"><label class="form-label">Owner / Contact Person *</label><input name="owner" class="form-control" type="text" value="{{ old('editing_shop_id') ? '' : old('owner') }}" required /></div>
      <div class="form-group"><label class="form-label">Mobile Number *</label><input name="phone" class="form-control" type="tel" value="{{ old('editing_shop_id') ? '' : old('phone') }}" required /></div>
      <div class="form-group"><label class="form-label">City *</label><input name="city" class="form-control" type="text" value="{{ old('editing_shop_id') ? '' : old('city') }}" required /></div>
      <div class="form-group"><label class="form-label">Full Address *</label><textarea name="address" class="form-control" rows="3" required>{{ old('editing_shop_id') ? '' : old('address') }}</textarea></div>
      <button type="submit" class="btn btn-primary btn-block">Save &amp; Start Order</button>
    </form>
  </div>
</div>

<div id="editShopModal" class="modal-backdrop {{ $openEditShopId ? 'open' : '' }}">
  <div class="modal-sheet">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
      <h3 style="font-size:16px; font-weight:700;">Edit Retail Shop</h3>
      <button id="closeEditShop" type="button" style="background:none; border:none; font-size:20px; cursor:pointer;">✕</button>
    </div>
    <form id="editShopForm" method="POST" action="{{ $openEditShopId ? route('employee.shops.update', $openEditShopId) : '#' }}">
      @csrf
      @method('PUT')
      <input type="hidden" name="editing_shop_id" id="editingShopId" value="{{ $openEditShopId }}" />
      @if ($errors->any() && old('editing_shop_id'))
        <div style="color:#b91c1c; font-size:12px; font-weight:700; margin-bottom:10px;">{{ $errors->first() }}</div>
      @endif
      <div class="form-group"><label class="form-label">Shop Name *</label><input id="editShopName" name="name" class="form-control" type="text" value="{{ old('name') }}" required /></div>
      <div class="form-group"><label class="form-label">Owner / Contact Person *</label><input id="editShopOwner" name="owner" class="form-control" type="text" value="{{ old('owner') }}" required /></div>
      <div class="form-group"><label class="form-label">Mobile Number *</label><input id="editShopPhone" name="phone" class="form-control" type="tel" value="{{ old('phone') }}" required /></div>
      <div class="form-group"><label class="form-label">City *</label><input id="editShopCity" name="city" class="form-control" type="text" value="{{ old('city') }}" required /></div>
      <div class="form-group"><label class="form-label">Full Address *</label><textarea id="editShopAddress" name="address" class="form-control" rows="3" required>{{ old('address') }}</textarea></div>
      <button type="submit" class="btn btn-primary btn-block">Save Changes</button>
    </form>
  </div>
</div>
@endsection
@push('scripts')
<script>
  const modal = document.getElementById('addShopModal');
  document.getElementById('openAddShop').addEventListener('click', () => modal.classList.add('open'));
  document.getElementById('closeAddShop').addEventListener('click', () => modal.classList.remove('open'));

  const editModal = document.getElementById('editShopModal');
  const editForm = document.getElementById('editShopForm');
  document.getElementById('closeEditShop').addEventListener('click', () => editModal.classList.remove('open'));
  document.querySelectorAll('.edit-shop-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      editForm.action = btn.dataset.action;
      document.getElementById('editingShopId').value = btn.dataset.id;
      document.getElementById('editShopName').value = btn.dataset.name;
      document.getElementById('editShopOwner').value = btn.dataset.owner;
      document.getElementById('editShopPhone').value = btn.dataset.phone;
      document.getElementById('editShopCity').value = btn.dataset.city;
      document.getElementById('editShopAddress').value = btn.dataset.address;
      editModal.classList.add('open');
    });
  });

  const searchInput = document.getElementById('shopSearch');
  let activeFilter = 'All';
  function render() {
    const q = searchInput.value.toLowerCase();
    document.querySelectorAll('.shop-item').forEach(function (el) {
      const matchFilter = activeFilter === 'All' || el.dataset.status === activeFilter;
      const matchQuery = el.dataset.search.includes(q);
      el.style.display = matchFilter && matchQuery ? '' : 'none';
    });
  }
  document.getElementById('shopChips').addEventListener('click', (e) => {
    if (!e.target.classList.contains('chip')) return;
    document.querySelectorAll('#shopChips .chip').forEach(c => c.classList.remove('active'));
    e.target.classList.add('active');
    activeFilter = e.target.dataset.filter;
    render();
  });
  searchInput.addEventListener('input', render);
</script>
@endpush
