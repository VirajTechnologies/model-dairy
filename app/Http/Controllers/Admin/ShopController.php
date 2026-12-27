<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Shop;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(): View
    {
        $shops = Shop::query()->withCount(['orders as orders_count' => fn ($q) => $q->where('status', 'Confirmed')])
            ->withSum(['orders as total_spend' => fn ($q) => $q->where('status', 'Confirmed')], 'total')
            ->orderBy('shop_code')
            ->get();

        return view('admin.shops', [
            'shops' => $shops,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'owner' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:20'],
            'city' => ['required', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:500'],
        ]);

        $next = ((int) Shop::query()->count()) + 201;
        while (Shop::query()->where('shop_code', 'SHP-'.$next)->exists()) {
            $next++;
        }

        $shop = Shop::query()->create([
            ...$data,
            'shop_code' => 'SHP-'.$next,
            'phone' => digits_only($data['phone']) ?: $data['phone'],
        ]);

        AuditLog::record('Registered Shop', $shop->shop_code, $shop->name);

        return back()->with('success', 'Retail shop registered!');
    }
}
