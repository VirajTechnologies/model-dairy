<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        [$from, $to, $tab] = $this->range($request);
        $report = $this->build($tab, $from, $to);

        return view('admin.reports', compact('from', 'to', 'tab', 'report'));
    }

    public function export(Request $request): StreamedResponse
    {
        [$from, $to, $tab] = $this->range($request);
        $report = $this->build($tab, $from, $to);

        return response()->streamDownload(function () use ($report) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $report['headers']);
            foreach ($report['rows'] as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, $report['filename']);
    }

    private function range(Request $request): array
    {
        $from = $request->date('from')?->toDateString() ?: today()->toDateString();
        $to = $request->date('to')?->toDateString() ?: today()->toDateString();
        $tab = $request->string('tab')->toString() ?: 'employee';

        return [$from, $to, $tab];
    }

    private function confirmed($from, $to)
    {
        return Order::query()->where('status', 'Confirmed')->whereDate('created_at', '>=', $from)->whereDate('created_at', '<=', $to);
    }

    private function build(string $tab, string $from, string $to): array
    {
        return match ($tab) {
            'employee_product' => $this->employeeProductReport($from, $to),
            'product' => $this->productReport($from, $to),
            'shop' => $this->shopReport($from, $to),
            'date' => $this->dateReport($from, $to),
            'payment' => $this->paymentReport($from, $to),
            default => $this->employeeReport($from, $to),
        };
    }

    private function employeeReport(string $from, string $to): array
    {
        $rows = Employee::query()->orderBy('emp_code')->get()->map(function (Employee $employee) use ($from, $to) {
            $orders = $employee->orders()->where('status', 'Confirmed')->whereDate('created_at', '>=', $from)->whereDate('created_at', '<=', $to);
            $creditSales = (float) (clone $orders)->where('payment_mode', 'Credit')->sum('total');
            $cashOrders = (float) (clone $orders)->where('payment_mode', 'Cash')->sum('total');
            $cashDueCollected = (float) $employee->collections()
                ->where('payment_mode', 'Cash')
                ->whereDate('collected_at', '>=', $from)
                ->whereDate('collected_at', '<=', $to)
                ->sum('amount');

            return [
                $employee->emp_code,
                $employee->name,
                $orders->count(),
                (float) (clone $orders)->whereDate('created_at', today())->sum('total'),
                $creditSales,
                $cashOrders + $cashDueCollected,
                (float) $orders->sum('total'),
            ];
        })->all();

        return [
            'filename' => 'employee-sales-report.csv',
            'headers' => ['Employee ID', 'Employee Name', 'Orders', 'Today Sales (₹)', 'Credit (₹)', 'Cash Collected (₹)', 'Period Sales (₹)'],
            'rows' => $rows,
        ];
    }

    private function employeeProductReport(string $from, string $to): array
    {
        $rows = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('employees', 'employees.id', '=', 'orders.employee_id')
            ->where('orders.status', 'Confirmed')
            ->whereDate('orders.created_at', '>=', $from)
            ->whereDate('orders.created_at', '<=', $to)
            ->selectRaw('employees.name as employee_name, order_items.product_name, order_items.unit, SUM(order_items.qty) as qty_sold, SUM(order_items.amount) as total_amount')
            ->groupBy('employees.id', 'employees.name', 'order_items.product_name', 'order_items.unit')
            ->orderBy('employees.name')
            ->orderBy('order_items.product_name')
            ->get()
            ->map(fn ($row) => [
                $row->employee_name,
                $row->product_name,
                $row->unit,
                (int) $row->qty_sold,
                (float) $row->total_amount,
            ])
            ->all();

        return [
            'filename' => 'employee-product-sales-report.csv',
            'headers' => ['Employee Name', 'Product Name', 'Unit', 'Qty Sold', 'Total Sales (₹)'],
            'rows' => $rows,
        ];
    }

    private function productReport(string $from, string $to): array
    {
        $sold = OrderItem::query()
            ->selectRaw('product_id, SUM(qty) as qty_sold, SUM(amount) as revenue')
            ->whereHas('order', fn ($q) => $q->where('status', 'Confirmed')->whereDate('created_at', '>=', $from)->whereDate('created_at', '<=', $to))
            ->groupBy('product_id')
            ->get()
            ->keyBy('product_id');

        $rows = Product::query()
            ->whereIn('id', $sold->keys())
            ->orderBy('sku')
            ->get()
            ->filter(fn (Product $product) => (int) ($sold->get($product->id)->qty_sold ?? 0) > 0)
            ->map(function (Product $product) use ($sold) {
                $row = $sold->get($product->id);

                return [
                    $product->sku,
                    $product->name,
                    $product->category,
                    (int) $row->qty_sold,
                    (float) $product->mrp,
                    (float) $product->price,
                    (float) $row->revenue,
                ];
            })
            ->values()
            ->all();

        return [
            'filename' => 'product-sales-report.csv',
            'headers' => ['SKU', 'Product Name', 'Category', 'Qty Sold', 'MRP (₹)', 'Selling Price (₹)', 'Total Revenue (₹)'],
            'rows' => $rows,
        ];
    }

    private function shopReport(string $from, string $to): array
    {
        $rows = Shop::query()->orderBy('shop_code')->get()->map(function (Shop $shop) use ($from, $to) {
            $orders = $shop->orders()->where('status', 'Confirmed')->whereDate('created_at', '>=', $from)->whereDate('created_at', '<=', $to);

            return [
                $shop->shop_code,
                $shop->name,
                $shop->city,
                $orders->count(),
                (float) $orders->sum('total'),
            ];
        })->all();

        return [
            'filename' => 'shop-purchase-report.csv',
            'headers' => ['Shop ID', 'Retail Shop Name', 'City', 'Orders', 'Total Purchases (₹)'],
            'rows' => $rows,
        ];
    }

    private function dateReport(string $from, string $to): array
    {
        $rows = $this->confirmed($from, $to)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as orders_count, COUNT(DISTINCT employee_id) as employees_count, SUM(total) as gross')
            ->groupBy('day')
            ->orderBy('day')
            ->get()
            ->map(fn ($row) => [$row->day, 'Daily', $row->orders_count, $row->employees_count, (float) $row->gross])
            ->all();

        return [
            'filename' => 'date-wise-sales-report.csv',
            'headers' => ['Period / Date', 'Granularity', 'Total Orders', 'Active Employees', 'Gross Sales (₹)'],
            'rows' => $rows,
        ];
    }

    private function paymentReport(string $from, string $to): array
    {
        $total = (float) $this->confirmed($from, $to)->sum('total');
        $rows = $this->confirmed($from, $to)
            ->selectRaw('payment_mode, COUNT(*) as orders_count, SUM(total) as amount')
            ->groupBy('payment_mode')
            ->get()
            ->map(function ($row) use ($total) {
                $share = $total > 0 ? round(((float) $row->amount / $total) * 100).'%' : '0%';

                return [$row->payment_mode, $row->orders_count, $share, (float) $row->amount];
            })->all();

        return [
            'filename' => 'payment-mode-report.csv',
            'headers' => ['Payment Mode', 'Orders Count', 'Share (%)', 'Total Amount (₹)'],
            'rows' => $rows,
        ];
    }
}
