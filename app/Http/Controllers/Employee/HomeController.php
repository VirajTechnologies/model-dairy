<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $employee = auth('employee')->user();
        $todayOrders = $employee->orders()
            ->where('status', 'Confirmed')
            ->whereDate('created_at', today())
            ->get();

        $start = today()->subDays(6);
        $recentByDay = $employee->orders()
            ->where('status', 'Confirmed')
            ->whereDate('created_at', '>=', $start)
            ->get()
            ->groupBy(fn ($order) => $order->created_at->toDateString());

        $dailySales = collect(range(6, 0))->map(function (int $daysAgo) use ($recentByDay) {
            $date = today()->subDays($daysAgo);
            $dayOrders = $recentByDay->get($date->toDateString(), collect());

            return [
                'label' => $daysAgo === 0 ? 'Today' : $date->format('D'),
                'total' => (float) $dayOrders->sum('total'),
                'count' => $dayOrders->count(),
                'is_today' => $daysAgo === 0,
            ];
        })->values();

        $paymentTotals = [
            'Cash' => (float) $todayOrders->where('payment_mode', 'Cash')->sum('total'),
            'UPI' => (float) $todayOrders->where('payment_mode', 'UPI')->sum('total'),
            'Credit' => (float) $todayOrders->where('payment_mode', 'Credit')->sum('total'),
        ];

        $shops = Shop::query()->visibleToEmployee($employee->id)->orderBy('name')->get();
        $visitedToday = $todayOrders->pluck('shop_id')->unique()->count();

        return view('employee.home', [
            'employee' => $employee,
            'ordersToday' => $todayOrders->count(),
            'salesToday' => (float) $todayOrders->sum('total'),
            'visitedToday' => $visitedToday,
            'totalShops' => $shops->count(),
            'dailySales' => $dailySales,
            'paymentTotals' => $paymentTotals,
            'shops' => $shops,
        ]);
    }
}
