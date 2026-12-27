@extends('layouts.admin')
@section('title', 'Retail Shops')
@section('page', 'shops')
@push('head') @include('admin.partials.datatables') @endpush
@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Retail Shops</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#shopModal"><i class="ri-add-line align-bottom me-1"></i> Register Shop</button>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xl-3 col-md-6"><div class="card card-animate"><div class="card-body"><p class="text-uppercase fw-medium text-muted mb-0">Active Retailers</p><h4 class="fs-22 fw-semibold mt-3 mb-1">{{ $shops->count() }}</h4><span class="text-success">Shops available to all employees</span></div></div></div>
</div>
<div class="card">
    <div class="card-body">
        @php $cities = $shops->pluck('city')->filter()->unique()->sort()->values(); @endphp
        <div class="row g-2 align-items-end mb-3 list-filters">
            <div class="col-sm-6 col-xl-3">
                <label class="form-label" for="filterShopCity">City</label>
                <select id="filterShopCity" class="form-select">
                    <option value="">All Cities</option>
                    @foreach ($cities as $city)
                        <option value="{{ $city }}">{{ $city }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-xl-2">
                <button type="button" id="resetShopFilters" class="btn btn-light w-100">Reset</button>
            </div>
        </div>
        <div class="table-responsive">
            <table id="shopTable" class="table table-bordered table-striped align-middle w-100">
                <thead><tr><th>Shop ID</th><th>Shop Name & Owner</th><th>City & Address</th><th>Orders</th><th>Total Purchases</th></tr></thead>
                <tbody>
                @foreach ($shops as $shop)
                    <tr data-city="{{ $shop->city }}">
                        <td><strong>{{ $shop->shop_code }}</strong></td>
                        <td><strong>{{ $shop->name }}</strong><div class="text-muted fs-12">{{ $shop->owner }} • {{ $shop->phone }}</div></td>
                        <td><strong>{{ $shop->city }}</strong><div class="text-muted fs-12">{{ $shop->address }}</div></td>
                        <td>{{ $shop->orders_count }}</td>
                        <td><strong>{{ inr($shop->total_spend) }}</strong></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="shopModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="{{ route('admin.shops.store') }}">
            @csrf
            <div class="modal-header"><h5 class="modal-title">Register Retail Shop</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Shop Name *</label><input name="name" class="form-control" required></div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">Owner Name *</label><input name="owner" class="form-control" required></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Phone Number *</label><input name="phone" class="form-control" required></div>
                </div>
                <div class="mb-3"><label class="form-label">City *</label><input name="city" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Full Address *</label><textarea name="address" class="form-control" rows="3" required></textarea></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Register Shop</button></div>
        </form>
    </div>
</div>
@endsection
@push('scripts') @include('admin.partials.datatables-js') @endpush
@push('page-scripts')
<script>
  const shopTable = initDataTable('#shopTable', { pageLength: 10 });
  bindListFilters('#shopTable', shopTable, {
    reset: 'resetShopFilters',
    fields: [{ id: 'filterShopCity', attr: 'city' }]
  });
</script>
@endpush
