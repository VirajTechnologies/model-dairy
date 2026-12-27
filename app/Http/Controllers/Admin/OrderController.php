<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Employee;
use App\Models\Order;
use App\Models\Shop;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
{
    public function index(): View
    {
        return view('admin.orders', [
            'auditLogs' => AuditLog::query()->latest()->limit(20)->get(),
            'orderShops' => Shop::query()->orderBy('name')->pluck('name'),
            'orderEmployees' => Employee::query()->orderBy('name')->pluck('name'),
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $query = Order::query()->with(['shop', 'employee', 'items']);

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->string('from')->toString());
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->string('to')->toString());
        }
        if ($request->filled('shop')) {
            $shop = $request->string('shop')->toString();
            $query->whereHas('shop', fn ($shops) => $shops->where('name', $shop));
        }
        if ($request->filled('employee')) {
            $employee = $request->string('employee')->toString();
            $query->whereHas('employee', fn ($employees) => $employees->where('name', $employee));
        }
        if ($request->filled('payment')) {
            $query->where('payment_mode', $request->string('payment')->toString());
        }
        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        return DataTables::eloquent($query)
            ->addColumn('shop_name', fn (Order $order) => $order->shop?->name)
            ->addColumn('employee_name', fn (Order $order) => $order->employee?->name)
            ->filterColumn('shop_name', function ($orders, $keyword) {
                $orders->whereHas('shop', fn ($shops) => $shops->where('name', 'like', '%'.$keyword.'%'));
            })
            ->filterColumn('employee_name', function ($orders, $keyword) {
                $orders->whereHas('employee', fn ($employees) => $employees->where('name', 'like', '%'.$keyword.'%'));
            })
            ->orderColumn('shop_name', function ($orders, $direction) {
                $orders->orderBy(
                    Shop::query()->select('name')->whereColumn('shops.id', 'orders.shop_id'),
                    $direction
                );
            })
            ->orderColumn('employee_name', function ($orders, $direction) {
                $orders->orderBy(
                    Employee::query()->select('name')->whereColumn('employees.id', 'orders.employee_id'),
                    $direction
                );
            })
            ->escapeColumns([])
            ->make(true);
    }

    public function void(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ]);

        if ($order->status === 'Voided') {
            return back()->withErrors(['reason' => 'This receipt is already voided.']);
        }

        DB::transaction(function () use ($order, $data) {
            if ($order->payment_mode === 'Credit') {
                $order->shop()->decrement('credit_due', min((float) $order->shop->credit_due, (float) $order->total));
            }

            $order->update([
                'status' => 'Voided',
                'void_reason' => $data['reason'],
                'voided_at' => now(),
            ]);

            AuditLog::record('Voided Bill', $order->receipt_no, $data['reason']);
        });

        return back()->with('success', 'Receipt '.$order->receipt_no.' voided & logged');
    }

    public function export(): StreamedResponse
    {
        $orders = Order::query()->with(['shop', 'employee'])->latest()->get();

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Receipt No', 'Date', 'Shop', 'Employee', 'Items', 'Payment', 'Total (INR)', 'Status']);
            foreach ($orders as $order) {
                fputcsv($out, [
                    $order->receipt_no,
                    $order->created_at->format('Y-m-d H:i'),
                    $order->shop?->name,
                    $order->employee?->name,
                    $order->items_count,
                    $order->payment_mode,
                    $order->total,
                    $order->status,
                ]);
            }
            fclose($out);
        }, 'kothas-phani-orders.csv');
    }
}
