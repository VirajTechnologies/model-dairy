<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ProductUnit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class ProductUnitController extends Controller
{
    public function index(): View
    {
        return view('admin.units');
    }

    public function data(Request $request): JsonResponse
    {
        $query = ProductUnit::query()->withCount('products');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        return DataTables::eloquent($query)
            ->escapeColumns([])
            ->make(true);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $data = $this->validated($request);
        $data['code'] = ProductUnit::nextCode();

        $unit = ProductUnit::query()->create($data);
        AuditLog::record('Created Unit', $unit->code, $unit->name);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Unit master saved.',
                'unit' => $unit,
            ]);
        }

        return back()->with('success', 'Unit master saved.');
    }

    public function update(Request $request, ProductUnit $productUnit): RedirectResponse|JsonResponse
    {
        $data = $this->validated($request, $productUnit->id);
        $productUnit->update($data);
        $productUnit->products()->update(['unit' => $productUnit->name]);
        AuditLog::record('Updated Unit', $productUnit->code, $productUnit->name);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Unit master updated.',
                'unit' => $productUnit->fresh(),
            ]);
        }

        return back()->with('success', 'Unit master updated.');
    }

    public function toggle(ProductUnit $productUnit): RedirectResponse
    {
        $productUnit->update(['status' => $productUnit->status === 'Active' ? 'Inactive' : 'Active']);
        AuditLog::record('Unit Status', $productUnit->code, $productUnit->name.' marked '.$productUnit->status);

        return back()->with('success', $productUnit->name.' marked as '.$productUnit->status);
    }

    private function validated(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:80', 'unique:product_units,name'.($id ? ','.$id : '')],
            'status' => ['required', 'in:Active,Inactive'],
        ]);
    }
}
