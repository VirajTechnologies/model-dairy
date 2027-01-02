<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Collection;
use App\Models\Shop;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CollectionController extends Controller
{
    public function index(): View
    {
        $employee = auth('employee')->user();
        $shops = Shop::query()->visibleToEmployee($employee->id)->where('credit_due', '>', 0)->orderByDesc('credit_due')->get();

        return view('employee.collections', [
            'employee' => $employee,
            'shops' => $shops,
            'totalDue' => (float) $shops->sum('credit_due'),
        ]);
    }

    public function store(Request $request, Shop $shop): RedirectResponse
    {
        $employee = auth('employee')->user();
        abort_unless($shop->isVisibleToEmployee($employee->id), 403);
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_mode' => ['required', 'in:Cash,UPI'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        if ($data['amount'] > (float) $shop->credit_due) {
            return back()->withErrors(['amount' => 'Amount cannot exceed pending due.']);
        }

        DB::transaction(function () use ($shop, $data, $employee) {
            Collection::query()->create([
                'shop_id' => $shop->id,
                'employee_id' => $employee->id,
                'amount' => $data['amount'],
                'payment_mode' => $data['payment_mode'],
                'notes' => $data['notes'] ?? null,
                'collected_at' => now(),
            ]);

            $shop->decrement('credit_due', $data['amount']);
            $shop->update(['last_paid_on' => today()]);
            AuditLog::record('Credit Collection', $shop->shop_code, inr($data['amount']).' via '.$data['payment_mode'], $employee->name);
        });

        return back()->with('success', 'Collected '.inr($data['amount']).' from '.$shop->name);
    }
}
