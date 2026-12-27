<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ProductCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class ProductCategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories');
    }

    public function data(Request $request): JsonResponse
    {
        $query = ProductCategory::query()->withCount('products');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        return DataTables::eloquent($query)
            ->escapeColumns([])
            ->make(true);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['code'] = ProductCategory::nextCode();

        $category = ProductCategory::query()->create($data);
        AuditLog::record('Created Category', $category->code, $category->name);

        return back()->with('success', 'Category master saved.');
    }

    public function update(Request $request, ProductCategory $productCategory): RedirectResponse
    {
        $data = $this->validated($request, $productCategory->id);
        $productCategory->update($data);
        $productCategory->products()->update(['category' => $productCategory->name]);
        AuditLog::record('Updated Category', $productCategory->code, $productCategory->name);

        return back()->with('success', 'Category master updated.');
    }

    public function toggle(ProductCategory $productCategory): RedirectResponse
    {
        $productCategory->update(['status' => $productCategory->status === 'Active' ? 'Inactive' : 'Active']);
        AuditLog::record('Category Status', $productCategory->code, $productCategory->name.' marked '.$productCategory->status);

        return back()->with('success', $productCategory->name.' marked as '.$productCategory->status);
    }

    private function validated(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:80', 'unique:product_categories,name'.($id ? ','.$id : '')],
            'status' => ['required', 'in:Active,Inactive'],
        ]);
    }
}
