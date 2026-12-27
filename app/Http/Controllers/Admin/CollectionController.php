<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use App\Models\Shop;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CollectionController extends Controller
{
    public function index(): View
    {
        $shops = Shop::query()->where('credit_due', '>', 0)->orderByDesc('credit_due')->get();
        $overdue = $shops->filter(fn (Shop $shop) => $shop->agingLabel() === '15+ Days');

        return view('admin.collections', [
            'shops' => $shops,
            'collections' => Collection::query()->with(['shop', 'employee', 'user'])->latest('collected_at')->limit(20)->get(),
            'totalDue' => (float) $shops->sum('credit_due'),
            'collectedToday' => (float) Collection::query()->whereDate('collected_at', today())->sum('amount'),
            'overdueAmount' => (float) $overdue->sum('credit_due'),
            'overdueCount' => $overdue->count(),
        ]);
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
