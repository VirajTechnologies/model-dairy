@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page', 'dashboard')
@push('head')
@include('admin.partials.datatables')
@endpush
@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Sales Overview Dashboard</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card card-animate"><div class="card-body">
            <p class="text-uppercase fw-medium text-muted mb-0">Today's Sales</p>
            <div class="d-flex align-items-end justify-content-between mt-4">
                <div>
                    <h4 class="fs-22 fw-semibold mb-2">{{ inr($todaySales) }}</h4>
                    <span class="text-muted">{{ $todayOrders }} orders today @if($change) • {{ number_format($change, 1) }}% vs yesterday @endif</span>
                </div>
                <div class="avatar-sm"><span class="avatar-title bg-primary-subtle rounded fs-3"><i class="bx bx-rupee text-primary"></i></span></div>
            </div>
        </div></div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card card-animate"><div class="card-body">
            <p class="text-uppercase fw-medium text-muted mb-0">Monthly Sales ({{ now()->format('M') }})</p>
            <div class="d-flex align-items-end justify-content-between mt-4">
                <div>
                    <h4 class="fs-22 fw-semibold mb-2">{{ inr($monthSales) }}</h4>
                    <span class="text-muted">Confirmed receipts this month</span>
                </div>
                <div class="avatar-sm"><span class="avatar-title bg-success-subtle rounded fs-3"><i class="bx bx-line-chart text-success"></i></span></div>
            </div>
        </div></div>
    </div>
    <div class="col-xl-3 col-md-6">
        <a href="{{ route('admin.collections') }}" class="text-reset">
            <div class="card card-animate"><div class="card-body">
                <p class="text-uppercase fw-medium text-muted mb-0">Pending Credit Dues</p>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold mb-2 text-warning">{{ inr($creditDue) }}</h4>
                        <span class="text-muted">{{ $creditShops }} shops • Collect</span>
                    </div>
                    <div class="avatar-sm"><span class="avatar-title bg-warning-subtle rounded fs-3"><i class="bx bx-wallet text-warning"></i></span></div>
                </div>
            </div></div>
        </a>
    </div>
    <div class="col-xl-3 col-md-6">
        <a href="{{ route('admin.products') }}" class="text-reset">
            <div class="card card-animate"><div class="card-body">
                <p class="text-uppercase fw-medium text-muted mb-0">Total Products</p>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold mb-2">{{ $products->count() }}</h4>
                        <span class="text-muted">{{ $categoryCounts->implode(' • ') }}</span>
                    </div>
                    <div class="avatar-sm"><span class="avatar-title bg-primary-subtle rounded fs-3"><i class="bx bx-package text-primary"></i></span></div>
                </div>
            </div></div>
        </a>
    </div>
</div>
<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4 class="card-title mb-0 flex-grow-1">Last 7 Days Sales (₹)</h4>
                <span class="badge bg-primary-subtle text-primary">Weekly Trend</span>
            </div>
            <div class="card-body"><div id="weeklySalesChart"></div></div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4 class="card-title mb-0 flex-grow-1">Top Performing Employees</h4>
                <a href="{{ route('admin.employees') }}" class="btn btn-soft-primary btn-sm btn-icon" title="Manage" aria-label="Manage"><i class="ri-user-settings-line"></i></a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="topEmpTable" class="table table-bordered table-striped align-middle w-100">
                        <thead><tr><th>Employee</th><th>Today</th><th>Month Total</th></tr></thead>
                        <tbody>
                        @foreach ($employees as $employee)
                            <tr>
                                <td><strong>{{ $employee->name }}</strong><div class="text-muted fs-12">{{ $employee->emp_code }}</div></td>
                                <td>{{ inr($employee->today_sales) }}</td>
                                <td><strong>{{ inr($employee->month_sales) }}</strong></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4 class="card-title mb-0 flex-grow-1">Recent Field Orders & Printed Receipts</h4>
                <a href="{{ route('admin.orders') }}" class="btn btn-primary btn-sm btn-icon" title="View All Orders" aria-label="View All Orders"><i class="ri-eye-line"></i></a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="recentOrdersTable" class="table table-bordered table-striped align-middle w-100">
                        <thead><tr><th>Receipt #</th><th>Date & Time</th><th>Retail Shop</th><th>Employee</th><th>Payment</th><th>Amount</th></tr></thead>
                        <tbody>
                        @foreach ($recentOrders as $order)
                            <tr>
                                <td><strong class="text-primary">{{ $order->receipt_no }}</strong></td>
                                <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                                <td>{{ $order->shop?->name }}</td>
                                <td>{{ $order->employee?->name }}</td>
                                <td><span class="badge bg-primary-subtle text-primary">{{ $order->payment_mode }}</span></td>
                                <td><strong>{{ inr($order->total) }}</strong></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
@include('admin.partials.datatables-js')
<script src="{{ asset('admin-theme/assets/libs/apexcharts/apexcharts.min.js') }}"></script>
@endpush
@push('page-scripts')
<script>
  initDataTable('#topEmpTable', { paging: false, searching: false, info: false });
  initDataTable('#recentOrdersTable', { pageLength: 5 });
  if (window.ApexCharts) {
    new ApexCharts(document.querySelector('#weeklySalesChart'), {
      chart: { type: 'bar', height: 280, toolbar: { show: false } },
      series: [{ name: 'Sales', data: @json($chart->pluck('total')) }],
      xaxis: { categories: @json($chart->pluck('label')) },
      colors: ['#C20116'],
      dataLabels: { enabled: false },
      plotOptions: { bar: { borderRadius: 4, columnWidth: '45%' } }
    }).render();
  }
</script>
@endpush
