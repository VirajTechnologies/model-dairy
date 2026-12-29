<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Employee;
use App\Models\Order;
use App\Models\Shop;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class EmployeeController extends Controller
{
    public function index(): View
    {
        $topEmployee = Employee::query()
            ->select('employees.*')
            ->selectSub(
                Order::query()
                    ->selectRaw('COALESCE(SUM(total), 0)')
                    ->whereColumn('employee_id', 'employees.id')
                    ->where('status', 'Confirmed')
                    ->whereDate('created_at', today()),
                'today_sales'
            )
            ->orderByDesc('today_sales')
            ->first();

        return view('admin.employees', [
            'activeCount' => Employee::query()->where('status', 'Active')->count(),
            'employeeCount' => Employee::query()->count(),
            'printersOnline' => Employee::query()->where('printer_status', 'Online')->count(),
            'todaySales' => (float) Order::query()->where('status', 'Confirmed')->whereDate('created_at', today())->sum('total'),
            'visitedToday' => Order::query()->where('status', 'Confirmed')->whereDate('created_at', today())->pluck('shop_id')->unique()->count(),
            'shopTotal' => Shop::query()->count(),
            'topEmployee' => $topEmployee,
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $query = Employee::query()
            ->select('employees.*')
            ->withSum(['orders as today_sales' => fn ($orders) => $orders->where('status', 'Confirmed')->whereDate('created_at', today())], 'total')
            ->withSum(['orders as month_sales' => fn ($orders) => $orders->where('status', 'Confirmed')->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)], 'total')
            ->selectSub(
                Order::query()
                    ->selectRaw('COUNT(DISTINCT shop_id)')
                    ->whereColumn('employee_id', 'employees.id')
                    ->where('status', 'Confirmed')
                    ->whereDate('created_at', today()),
                'visited_today'
            );

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        return DataTables::eloquent($query)
            ->filterColumn('name', function ($employees, $keyword) {
                $employees->where(function ($inner) use ($keyword) {
                    $inner->where('name', 'like', '%'.$keyword.'%')
                        ->orWhere('phone', 'like', '%'.$keyword.'%');
                });
            })
            ->escapeColumns([])
            ->make(true);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['emp_code'] = $this->nextCode();
        $data['phone'] = digits_only($data['phone']) ?: $data['phone'];
        $data['plain_pin'] = $data['pin'];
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
        } else {
            $data['plain_pin'] = $data['pin'];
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
        $employee->update(['pin' => $pin, 'plain_pin' => $pin]);
        AuditLog::record('PIN Reset', $employee->emp_code, 'New PIN issued');

        return back()->with('success', 'New PIN for '.$employee->name.' ('.$employee->emp_code.'): '.$pin);
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        if ($employee->orders()->exists()) {
            return back()->withErrors(['employee' => 'Cannot delete '.$employee->name.' because they have existing orders. Mark as Inactive instead.']);
        }

        $code = $employee->emp_code;
        $name = $employee->name;
        $employee->delete();
        AuditLog::record('Deleted Employee', $code, $name);

        return back()->with('success', 'Deleted employee '.$name);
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
