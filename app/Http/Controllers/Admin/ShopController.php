<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Shop;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class ShopController extends Controller
{
    public function index(): View
    {
        return view('admin.shops', [
            'shopCount' => Shop::query()->count(),
            'cities' => Shop::query()->whereNotNull('city')->where('city', '!=', '')->distinct()->orderBy('city')->pluck('city'),
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $query = Shop::query()
            ->with('employee:id,name,emp_code')
            ->withCount(['orders as orders_count' => fn ($orders) => $orders->where('status', 'Confirmed')])
            ->withSum(['orders as total_spend' => fn ($orders) => $orders->where('status', 'Confirmed')], 'total');

        if ($request->filled('city')) {
            $query->where('city', $request->string('city')->toString());
        }

        return DataTables::eloquent($query)
            ->filterColumn('name', function ($shops, $keyword) {
                $shops->where(function ($inner) use ($keyword) {
                    $inner->where('name', 'like', '%'.$keyword.'%')
                        ->orWhere('owner', 'like', '%'.$keyword.'%')
                        ->orWhere('phone', 'like', '%'.$keyword.'%');
                });
            })
            ->filterColumn('city', function ($shops, $keyword) {
                $shops->where(function ($inner) use ($keyword) {
                    $inner->where('city', 'like', '%'.$keyword.'%')
                        ->orWhere('address', 'like', '%'.$keyword.'%');
                });
            })
            ->escapeColumns([])
            ->make(true);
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
