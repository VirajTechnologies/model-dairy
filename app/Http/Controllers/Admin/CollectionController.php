<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use App\Models\Employee;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Yajra\DataTables\Facades\DataTables;

class CollectionController extends Controller
{
    public function index(): View
    {
        $overdue = Shop::query()->dueWithAging()->aging('15+ Days');

        $employeeCollectors = Employee::query()
            ->whereIn('id', Collection::query()->whereNotNull('employee_id')->select('employee_id'))
            ->orderBy('name')
            ->pluck('name');
        $userCollectors = User::query()
            ->whereIn('id', Collection::query()->whereNotNull('user_id')->whereNull('employee_id')->select('user_id'))
            ->orderBy('name')
            ->pluck('name');
        $collectors = $employeeCollectors->merge($userCollectors)->unique()->sort()->values();
        if (Collection::query()->whereNull('employee_id')->whereNull('user_id')->exists()) {
            $collectors = $collectors->push('Admin')->unique()->sort()->values();
        }

        return view('admin.collections', [
            'dueShopCount' => Shop::query()->where('credit_due', '>', 0)->count(),
            'totalDue' => (float) Shop::query()->where('credit_due', '>', 0)->sum('credit_due'),
            'collectedToday' => (float) Collection::query()->whereDate('collected_at', today())->sum('amount'),
            'overdueAmount' => (float) (clone $overdue)->sum('shops.credit_due'),
            'overdueCount' => (clone $overdue)->count(),
            'collectionShops' => Shop::query()->orderBy('name')->pluck('name'),
            'collectors' => $collectors,
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $query = Shop::query()->dueWithAging();

        if ($request->filled('aging')) {
            $query->aging($request->string('aging')->toString());
        }

        return DataTables::eloquent($query)
            ->addColumn('aging', fn (Shop $shop) => $shop->agingLabel())
            ->addColumn('last_paid', fn (Shop $shop) => optional($shop->last_paid_on)->format('Y-m-d'))
            ->filterColumn('aging', function () {
                // Aging is filtered through the dedicated Aging dropdown.
            })
            ->orderColumn('aging', function ($shops, $direction) {
                $shops->orderBy('shops.credit_due', $direction);
            })
            ->escapeColumns([])
            ->make(true);
    }

    public function logData(Request $request): JsonResponse
    {
        $query = Collection::query()->with(['shop', 'employee', 'user']);

        if ($request->filled('from')) {
            $query->whereDate('collected_at', '>=', $request->string('from')->toString());
        }
        if ($request->filled('to')) {
            $query->whereDate('collected_at', '<=', $request->string('to')->toString());
        }
        if ($request->filled('shop')) {
            $shop = $request->string('shop')->toString();
            $query->whereHas('shop', fn ($shops) => $shops->where('name', $shop));
        }
        if ($request->filled('collector')) {
            $collector = $request->string('collector')->toString();
            $query->where(function ($collections) use ($collector) {
                $collections->whereHas('employee', fn ($employees) => $employees->where('name', $collector))
                    ->orWhere(function ($inner) use ($collector) {
                        $inner->whereNull('employee_id')->whereHas('user', fn ($users) => $users->where('name', $collector));
                    });

                if ($collector === 'Admin') {
                    $collections->orWhere(function ($inner) {
                        $inner->whereNull('employee_id')->whereNull('user_id');
                    });
                }
            });
        }
        if ($request->filled('mode')) {
            $query->where('payment_mode', $request->string('mode')->toString());
        }

        return DataTables::eloquent($query)
            ->addColumn('shop_name', fn (Collection $collection) => $collection->shop?->name)
            ->addColumn('collector', fn (Collection $collection) => $collection->collectorName())
            ->addColumn('collected_on', fn (Collection $collection) => $collection->collected_at?->format('Y-m-d H:i'))
            ->filterColumn('shop_name', function ($collections, $keyword) {
                $collections->whereHas('shop', fn ($shops) => $shops->where('name', 'like', '%'.$keyword.'%'));
            })
            ->filterColumn('collector', function ($collections, $keyword) {
                $collections->where(function ($inner) use ($keyword) {
                    $inner->whereHas('employee', fn ($employees) => $employees->where('name', 'like', '%'.$keyword.'%'))
                        ->orWhereHas('user', fn ($users) => $users->where('name', 'like', '%'.$keyword.'%'));
                });
            })
            ->orderColumn('shop_name', function ($collections, $direction) {
                $collections->orderBy(
                    Shop::query()->select('name')->whereColumn('shops.id', 'collections.shop_id'),
                    $direction
                );
            })
            ->escapeColumns([])
            ->make(true);
    }

    public function export(): StreamedResponse
    {
        $shops = Shop::query()->where('credit_due', '>', 0)->get();

        return response()->streamDownload(function () use ($shops) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Shop ID', 'Shop Name', 'Owner', 'Last Paid', 'Aging', 'Pending Due (INR)']);
            foreach ($shops as $shop) {
                fputcsv($out, [
                    $shop->shop_code,
                    $shop->name,
                    $shop->owner,
                    optional($shop->last_paid_on)->format('Y-m-d'),
                    $shop->agingLabel(),
                    $shop->credit_due,
                ]);
            }
            fclose($out);
        }, 'credit-collections.csv');
    }
}
