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

        $shops = Shop::query()->orderBy('name')->get();

        return view('employee.home', [
            'employee' => $employee,
            'ordersToday' => $todayOrders->count(),
            'salesToday' => $todayOrders->sum('total'),
            'shops' => $shops,
        ]);
    }
}
