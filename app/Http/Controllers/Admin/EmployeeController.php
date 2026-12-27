<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Employee;
use App\Models\Order;
use App\Models\Shop;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(): View
    {
        $employees = Employee::query()->orderBy('emp_code')->get()->map(function (Employee $employee) {
            $employee->today_sales = (float) $employee->orders()->where('status', 'Confirmed')->whereDate('created_at', today())->sum('total');
            $employee->month_sales = (float) $employee->orders()->where('status', 'Confirmed')->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('total');
            $employee->visited_today = $employee->orders()
                ->where('status', 'Confirmed')
                ->whereDate('created_at', today())
                ->pluck('shop_id')
                ->unique()
                ->count();

            return $employee;
        });

        $todaySales = (float) Order::query()->where('status', 'Confirmed')->whereDate('created_at', today())->sum('total');
        $top = $employees->sortByDesc('today_sales')->first();

        return view('admin.employees', [
            'employees' => $employees,
            'activeCount' => $employees->where('status', 'Active')->count(),
            'printersOnline' => $employees->where('printer_status', 'Online')->count(),
            'todaySales' => $todaySales,
            'visitedToday' => Order::query()->where('status', 'Confirmed')->whereDate('created_at', today())->pluck('shop_id')->unique()->count(),
            'shopTotal' => Shop::query()->count(),
            'topEmployee' => $top,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['emp_code'] = $this->nextCode();
        $data['phone'] = digits_only($data['phone']) ?: $data['phone'];
        $data['printer_status'] = 'Offline';

        $employee = Employee::query()->create($data);
        AuditLog::record('Created Employee', $employee->emp_code, $employee->name);

        return back()->with('success', 'Employee created & credentials activated!');
    }

    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $data = $this->validated($request, $employee->id, false);
        $data['phone'] = digits_only($data['phone']) ?: $data['phone'];
        if (empty($data['pin'])) {
            unset($data['pin']);
        }

        $employee->update($data);
        AuditLog::record('Updated Employee', $employee->emp_code, $employee->name);

        return back()->with('success', 'Updated '.$employee->name);
    }

    public function toggle(Employee $employee): RedirectResponse
    {
        $employee->update(['status' => $employee->status === 'Active' ? 'Inactive' : 'Active']);
        AuditLog::record('Status Change', $employee->emp_code, $employee->name.' marked '.$employee->status);

        return back()->with('success', $employee->name.' marked as '.$employee->status);
    }

    public function resetPin(Request $request, Employee $employee): RedirectResponse
    {
        $pin = (string) random_int(1000, 9999);
        $employee->update(['pin' => $pin]);
        AuditLog::record('PIN Reset', $employee->emp_code, 'New PIN issued');

        return back()->with('success', 'New PIN for '.$employee->name.' ('.$employee->emp_code.'): '.$pin);
    }

    private function validated(Request $request, ?int $id = null, bool $pinRequired = true): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:20', 'unique:employees,phone'.($id ? ','.$id : '')],
            'username' => ['required', 'string', 'max:60', 'unique:employees,username'.($id ? ','.$id : '')],
            'pin' => [$pinRequired ? 'required' : 'nullable', 'string', 'min:4', 'max:20'],
            'status' => ['required', 'in:Active,Inactive'],
        ]);
    }

    private function nextCode(): string
    {
        $max = Employee::query()->pluck('emp_code')->map(fn ($code) => (int) str_replace('EMP-', '', $code))->max();

        return 'EMP-'.(($max ?: 100) + 1);
    }
}
