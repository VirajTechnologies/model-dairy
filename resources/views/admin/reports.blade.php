@extends('layouts.admin')
@section('title', 'Reports & Excel')
@section('page', 'reports')
@push('head') @include('admin.partials.datatables') @endpush
@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Reports & Sales Analytics</h4>
            <div class="d-flex gap-2">
                <button class="btn btn-soft-secondary btn-icon" title="Print / PDF" aria-label="Print / PDF" onclick="window.print()"><i class="ri-printer-line"></i></button>
                <a class="btn btn-success" href="{{ route('admin.reports.export', array_filter(['tab' => $tab, 'from' => $from, 'to' => $to, 'employee_id' => $employeeId])) }}">Download Excel (.csv)</a>
            </div>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-header">
        <ul class="nav nav-tabs-custom card-header-tabs">
            @foreach (['employee' => 'Employee-wise', 'employee_product' => 'Item wise Sales Report', 'product' => 'Product-wise', 'shop' => 'Shop-wise', 'date' => 'Date-wise', 'payment' => 'Payment Mode'] as $key => $label)
                <li class="nav-item">
                    <a class="nav-link {{ $tab === $key ? 'active' : '' }}" href="{{ route('admin.reports', array_filter(['tab' => $key, 'from' => $from, 'to' => $to, 'employee_id' => $employeeId])) }}">{{ $label }}</a>
                </li>
            @endforeach
        </ul>
    </div>
    <div class="card-body">
        <form id="reportFilterForm" class="d-flex flex-wrap gap-2 align-items-center mb-3" method="GET" action="{{ route('admin.reports') }}">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <select id="quickRange" class="form-select" style="max-width:160px;">
                <option value="today">Today</option>
                <option value="yesterday">Yesterday</option>
                <option value="week">This Week</option>
                <option value="month">This Month</option>
                <option value="custom">Custom</option>
            </select>
            <input type="date" id="fromDate" name="from" class="form-control" value="{{ $from }}" style="max-width:180px;" />
            <span class="text-muted">to</span>
            <input type="date" id="toDate" name="to" class="form-control" value="{{ $to }}" style="max-width:180px;" />
            <select id="employeeFilter" name="employee_id" class="form-select" style="max-width:240px;">
                <option value="">All Employees</option>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}" @selected((int) $employeeId === (int) $employee->id)>{{ $employee->name }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary" type="submit">Apply</button>
        </form>
        <div class="table-responsive">
            <table id="reportTable" class="table table-bordered table-striped align-middle w-100">
                <thead><tr>@foreach ($report['headers'] as $header)<th>{{ $header }}</th>@endforeach</tr></thead>
                <tbody>
                @foreach ($report['rows'] as $row)
                    <tr>
                        @foreach ($row as $index => $cell)
                            <td>
                                @if ($index === count($row) - 1 && is_numeric($cell))
                                    <strong>{{ inr($cell) }}</strong>
                                @elseif (str_contains($report['headers'][$index] ?? '', '₹') && is_numeric($cell))
                                    {{ inr($cell) }}
                                @else
                                    {{ $cell }}
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                    <tr class="table-light">
                        @foreach ($report['headers'] as $index => $header)
                            <th class="fw-bold">@if ($index === 0) Total @endif</th>
                        @endforeach
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
@push('scripts') @include('admin.partials.datatables-js') @endpush
@push('page-scripts')
<script>
  const reportTable = initDataTable('#reportTable', { pageLength: 10 });
  const reportHeaders = @json($report['headers']);

  function updateReportTotals() {
    if (!reportTable) return;
    const footerCells = document.querySelectorAll('#reportTable tfoot th');
    const skipPriceCols = ['MRP (₹)', 'Selling Price (₹)'];
    const sums = reportHeaders.map(() => 0);

    reportTable.rows({ search: 'applied' }).nodes().each(function (tr) {
      const tds = tr.querySelectorAll('td');
      reportHeaders.forEach((h, idx) => {
        if (idx === 0 || skipPriceCols.includes(h)) return;
        const isQtyOrOrder = ['Orders', 'Total Orders', 'Orders Count', 'Qty Sold'].includes(h);
        const isMoney = h.includes('₹');
        if (!isQtyOrOrder && !isMoney) return;
        const raw = (tds[idx]?.textContent || '').replace(/[^0-9.-]/g, '');
        const num = parseFloat(raw);
        if (!Number.isNaN(num)) sums[idx] += num;
      });
    });

    reportHeaders.forEach((h, idx) => {
      if (!footerCells[idx] || idx === 0 || skipPriceCols.includes(h)) return;
      if (['Orders', 'Total Orders', 'Orders Count', 'Qty Sold'].includes(h)) {
        footerCells[idx].textContent = sums[idx].toLocaleString('en-IN');
      } else if (h.includes('₹')) {
        footerCells[idx].textContent = formatINR(sums[idx]);
      }
    });
  }

  if (reportTable) {
    updateReportTotals();
    reportTable.on('draw', updateReportTotals);
  }

  (function () {
    const form = document.getElementById('reportFilterForm');
    const quick = document.getElementById('quickRange');
    const fromEl = document.getElementById('fromDate');
    const toEl = document.getElementById('toDate');

    const presets = {
      today: [@json(today()->toDateString()), @json(today()->toDateString())],
      yesterday: [@json(today()->subDay()->toDateString()), @json(today()->subDay()->toDateString())],
      week: [@json(now()->startOfWeek()->toDateString()), @json(today()->toDateString())],
      month: [@json(now()->startOfMonth()->toDateString()), @json(today()->toDateString())]
    };

    function syncPresetFromDates() {
      const f = fromEl.value;
      const t = toEl.value;
      let matched = 'custom';
      for (const [key, [pf, pt]] of Object.entries(presets)) {
        if (f === pf && t === pt) {
          matched = key;
          break;
        }
      }
      quick.value = matched;
    }

    syncPresetFromDates();

    quick.addEventListener('change', () => {
      const range = presets[quick.value];
      if (!range) return;
      fromEl.value = range[0];
      toEl.value = range[1];
      form.submit();
    });

    fromEl.addEventListener('change', syncPresetFromDates);
    toEl.addEventListener('change', syncPresetFromDates);
  })();
</script>
@endpush
