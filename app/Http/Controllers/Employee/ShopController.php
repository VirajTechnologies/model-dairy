<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Shop;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $employee = auth('employee')->user();
        $shops = Shop::query()
            ->visibleToEmployee($employee->id)
            ->with('employee:id,username,name')
            ->with(['orders' => fn ($q) => $q->where('status', 'Confirmed')->where('employee_id', $employee->id)->latest()])
            ->orderBy('name')
            ->get()
            ->map(function (Shop $shop) {
                $last = $shop->orders->first();
                $visitedToday = $shop->orders->contains(fn ($order) => $order->created_at->isToday());

                $shop->visit_status = $visitedToday ? 'Visited' : 'Pending';
                $shop->last_order_label = $last ? inr($last->total) : '₹0';

                return $shop;
            });

        return view('employee.shops', [
            'employee' => $employee,
            'shops' => $shops,
            'openRegister' => $request->boolean('new'),
            'openEditShopId' => old('editing_shop_id'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $employee = auth('employee')->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'owner' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:20'],
            'city' => ['required', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:500'],
        ]);

        $next = (int) Shop::query()->max('id') + 201;
        $shop = Shop::query()->create([
            'shop_code' => 'SHP-'.$next,
            'name' => $data['name'],
            'owner' => $data['owner'],
            'phone' => digits_only($data['phone']) ?: $data['phone'],
            'city' => $data['city'],
            'address' => $data['address'],
            'employee_id' => $employee->id,
        ]);

        AuditLog::record('Registered Shop', $shop->shop_code, $shop->name, $employee->name);

        return redirect()
            ->route('employee.orders.create', ['shop_id' => $shop->id])
            ->with('success', 'Shop registered successfully!');
    }

    public function update(Request $request, Shop $shop): RedirectResponse
    {
        $employee = auth('employee')->user();
        abort_unless($shop->isVisibleToEmployee($employee->id), 403);
        abort_if($shop->employee_id, 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'owner' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:20'],
            'city' => ['required', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:500'],
        ]);

        $shop->fill([
            'name' => $data['name'],
            'owner' => $data['owner'],
            'phone' => digits_only($data['phone']) ?: $data['phone'],
            'city' => $data['city'],
            'address' => $data['address'],
        ]);

        if (! $shop->employee_id) {
            $shop->employee_id = $employee->id;
        }

        $shop->save();

        AuditLog::record('Updated Shop', $shop->shop_code, $shop->name, $employee->name);

        return redirect()
            ->route('employee.shops')
            ->with('success', 'Shop updated successfully!');
    }
}
