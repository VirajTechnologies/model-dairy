<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    public function index(): View
    {
        return view('admin.orders', [
            'orders' => Order::query()->with(['shop', 'employee', 'items'])->latest()->get(),
            'auditLogs' => AuditLog::query()->latest()->limit(20)->get(),
        ]);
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
