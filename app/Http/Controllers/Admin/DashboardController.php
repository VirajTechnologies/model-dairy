<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Shop;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $todaySales = (float) Order::query()->where('status', 'Confirmed')->whereDate('created_at', today())->sum('total');
        $yesterdaySales = (float) Order::query()->where('status', 'Confirmed')->whereDate('created_at', today()->subDay())->sum('total');
        $todayOrders = Order::query()->where('status', 'Confirmed')->whereDate('created_at', today())->count();
        $monthSales = (float) Order::query()->where('status', 'Confirmed')->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('total');
        $creditDue = (float) Shop::query()->sum('credit_due');
        $creditShops = Shop::query()->where('credit_due', '>', 0)->count();
        $products = Product::query()->get();
        $categoryCounts = ProductCategory::query()->orderBy('code')->get()->map(function (ProductCategory $category) use ($products) {
            return $category->name.': '.$products->where('category', $category->name)->count();
        });

        $chart = collect(range(6, 0))->map(function ($daysAgo) {
            $date = today()->subDays($daysAgo);

            return [
                'label' => $daysAgo === 0 ? 'Today' : $date->format('D'),
                'total' => (float) Order::query()->where('status', 'Confirmed')->whereDate('created_at', $date)->sum('total'),
            ];
        });

        $employees = Employee::query()->orderBy('name')->get()->map(function (Employee $employee) {
            $employee->today_sales = (float) $employee->orders()->where('status', 'Confirmed')->whereDate('created_at', today())->sum('total');
            $employee->month_sales = (float) $employee->orders()->where('status', 'Confirmed')->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('total');

            return $employee;
        })->sortByDesc('today_sales')->values();

        $recentOrders = Order::query()->with(['shop', 'employee'])->latest()->limit(10)->get();
        $change = $yesterdaySales > 0 ? (($todaySales - $yesterdaySales) / $yesterdaySales) * 100 : 0;

        return view('admin.dashboard', compact(
            'todaySales',
            'todayOrders',
            'monthSales',
            'creditDue',
            'creditShops',
            'products',
            'categoryCounts',
            'chart',
            'employees',
            'recentOrders',
            'change'
        ));
    }
}
