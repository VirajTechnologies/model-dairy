<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\EmployeeLocation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
            'accuracy' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'event' => ['nullable', 'string', 'max:32'],
        ]);

        $employee = auth('employee')->user();
        $now = now();
        $accuracy = isset($data['accuracy']) ? (int) round((float) $data['accuracy']) : null;

        $employee->forceFill([
            'last_lat' => $data['lat'],
            'last_lng' => $data['lng'],
            'last_accuracy' => $accuracy,
            'last_location_at' => $now,
        ])->save();

        // Avoid flooding history with duplicate pings within 25 seconds
        $recent = EmployeeLocation::query()
            ->where('employee_id', $employee->id)
            ->latest('recorded_at')
            ->first();

        if (! $recent || $recent->recorded_at->diffInSeconds($now) >= 25 || ($data['event'] ?? 'ping') !== 'ping') {
            EmployeeLocation::query()->create([
                'employee_id' => $employee->id,
                'lat' => $data['lat'],
                'lng' => $data['lng'],
                'accuracy' => $accuracy,
                'event' => $data['event'] ?? 'ping',
                'recorded_at' => $now,
            ]);
        }

        return response()->json(['ok' => true, 'recorded_at' => $now->toIso8601String()]);
    }
}
