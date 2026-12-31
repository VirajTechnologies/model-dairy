<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __invoke(Request $request): View
    {
        $employee = auth('employee')->user();
        $from = $request->date('from')?->toDateString() ?: today()->toDateString();
        $to = $request->date('to')?->toDateString() ?: today()->toDateString();
        $payment = $request->string('payment')->toString() ?: 'All';

        $itemsQuery = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin('products', 'products.id', '=', 'order_items.product_id')
            ->where('orders.employee_id', $employee->id)
            ->where('orders.status', 'Confirmed')
            ->whereDate('orders.created_at', '>=', $from)
            ->whereDate('orders.created_at', '<=', $to);

        if (in_array($payment, ['Cash', 'UPI', 'Credit'], true)) {
            $itemsQuery->where('orders.payment_mode', $payment);
        }

        $rows = $itemsQuery
            ->selectRaw("COALESCE(products.category, 'Items') as category, order_items.product_name, order_items.rate, SUM(order_items.qty) as qty_sold, SUM(order_items.amount) as total_amount, COALESCE(MIN(products.sort_order), 9999) as sort_order")
            ->groupBy('category', 'order_items.product_name', 'order_items.rate')
            ->orderBy('category')
            ->orderBy('sort_order')
            ->orderBy('order_items.product_name')
            ->get();

        $categories = $rows->groupBy('category')->map(function ($group, $category) {
            return [
                'name' => $category,
                'qty' => (int) $group->sum('qty_sold'),
                'amount' => (float) $group->sum('total_amount'),
                'items' => $group->map(fn ($r) => [
                    'name' => $r->product_name,
                    'qty' => (int) $r->qty_sold,
                    'rate' => (float) $r->rate,
                    'amount' => (float) $r->total_amount,
                ])->values(),
            ];
        })->values();

        $ordersBase = Order::query()
            ->where('employee_id', $employee->id)
            ->where('status', 'Confirmed')
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to);

        if (in_array($payment, ['Cash', 'UPI', 'Credit'], true)) {
            $ordersBase->where('payment_mode', $payment);
        }

        $paymentTotals = (clone $ordersBase)
            ->selectRaw('payment_mode, SUM(total) as total')
            ->groupBy('payment_mode')
            ->pluck('total', 'payment_mode')
            ->map(fn ($v) => (float) $v)
            ->all();

        return view('employee.reports', [
            'employee' => $employee,
            'from' => $from,
            'to' => $to,
            'payment' => $payment,
            'categories' => $categories,
            'grandTotal' => (float) $rows->sum('total_amount'),
            'totalQty' => (int) $rows->sum('qty_sold'),
            'paymentTotals' => $paymentTotals,
        ]);
    }
}
