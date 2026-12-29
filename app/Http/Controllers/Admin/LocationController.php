<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\EmployeeLocation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(): View
    {
        $employees = Employee::query()
            ->where('status', 'Active')
            ->orderBy('name')
            ->get(['id', 'emp_code', 'name', 'phone', 'last_lat', 'last_lng', 'last_accuracy', 'last_location_at']);

        return view('admin.locations', [
            'employees' => $employees,
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $employees = Employee::query()
            ->where('status', 'Active')
            ->orderBy('name')
            ->get(['id', 'emp_code', 'name', 'phone', 'last_lat', 'last_lng', 'last_accuracy', 'last_location_at'])
            ->map(function (Employee $emp) {
                return [
                    'id' => $emp->id,
                    'emp_code' => $emp->emp_code,
                    'name' => $emp->name,
                    'phone' => $emp->phone,
                    'lat' => $emp->last_lat !== null ? (float) $emp->last_lat : null,
                    'lng' => $emp->last_lng !== null ? (float) $emp->last_lng : null,
                    'accuracy' => $emp->last_accuracy,
                    'last_location_at' => $emp->last_location_at?->toIso8601String(),
                    'last_seen_human' => $emp->last_location_at?->diffForHumans() ?? 'Never',
                    'last_seen_time' => $emp->last_location_at?->format('d M Y, h:i A') ?? '—',
                ];
            })
            ->values();

        $trail = [];
        $employeeId = $request->integer('employee_id');
        $date = $request->string('date')->toString() ?: today()->toDateString();

        if ($employeeId > 0) {
            $trail = EmployeeLocation::query()
                ->where('employee_id', $employeeId)
                ->whereDate('recorded_at', $date)
                ->orderBy('recorded_at')
                ->get(['lat', 'lng', 'accuracy', 'event', 'recorded_at'])
                ->map(fn (EmployeeLocation $loc) => [
                    'lat' => (float) $loc->lat,
                    'lng' => (float) $loc->lng,
                    'accuracy' => $loc->accuracy,
                    'event' => $loc->event,
                    'time' => $loc->recorded_at->format('h:i:s A'),
                ])
                ->values();
        }

        return response()->json([
            'employees' => $employees,
            'trail' => $trail,
            'date' => $date,
        ]);
    }
}
