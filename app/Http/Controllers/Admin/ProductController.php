<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductUnit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products', [
            'categories' => ProductCategory::query()->orderBy('code')->get(),
            'units' => ProductUnit::query()->orderBy('code')->get(),
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $query = Product::query();

        if ($request->filled('category')) {
            $query->where('category', $request->string('category')->toString());
        }
        if ($request->filled('unit')) {
            $query->where('unit', $request->string('unit')->toString());
        }
        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }
        if ($request->filled('availability')) {
            $query->where('availability', $request->string('availability')->toString());
        }

        return DataTables::eloquent($query)
            ->addColumn('image_url', fn (Product $product) => $product->imageUrl())
            ->filterColumn('name', function ($products, $keyword) {
                $products->where(function ($inner) use ($keyword) {
                    $inner->where('name', 'like', '%'.$keyword.'%')
                        ->orWhere('sku', 'like', '%'.$keyword.'%');
                });
            })
            ->escapeColumns([])
            ->make(true);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        unset($data['photo']);
        $data = $this->withCategoryName($data);
        $data = $this->withUnitName($data);
        $data['sku'] = $this->nextSku();
        $data['image'] = $this->storeImage($request) ?: ($data['image'] ?? null);

        $product = Product::query()->create($data);
        AuditLog::record('Created Product', $product->sku, $product->name);

        return back()->with('success', 'Product added and synced to mobile app!');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validated($request);
        unset($data['photo']);
        $data = $this->withCategoryName($data);
        $data = $this->withUnitName($data);
        $uploaded = $this->storeImage($request);
        if ($uploaded) {
            $data['image'] = $uploaded;
        } elseif ($request->filled('image')) {
            $data['image'] = $request->string('image')->toString();
        }

        $product->update($data);
        AuditLog::record('Updated Product', $product->sku, $product->name);

        return back()->with('success', 'Product & image updated and synced to mobile app!');
    }

    public function toggle(Product $product): RedirectResponse
    {
        $product->update(['availability' => $product->availability === 'Active' ? 'Inactive' : 'Active']);
        AuditLog::record('Product Status', $product->sku, $product->name.' marked '.$product->availability);

        return back()->with('success', $product->name.' marked as '.$product->availability);
    }

    public function destroy(Product $product): RedirectResponse
    {
        $sku = $product->sku;
        $name = $product->name;
        $product->delete();
        AuditLog::record('Deleted Product', $sku, $name);

        return back()->with('success', 'Deleted product '.$name);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'category_id' => ['required', 'exists:product_categories,id'],
            'unit_id' => ['required', 'exists:product_units,id'],
            'mrp' => ['required', 'numeric', 'min:1'],
            'price' => ['required', 'numeric', 'min:1', 'lte:mrp'],
            'status' => ['required', 'in:In Stock,Low Stock'],
            'availability' => ['required', 'in:Active,Inactive'],
            'image' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);
    }

    private function withCategoryName(array $data): array
    {
        $category = ProductCategory::query()->findOrFail($data['category_id']);
        $data['category'] = $category->name;

        return $data;
    }

    private function withUnitName(array $data): array
    {
        $unit = ProductUnit::query()->findOrFail($data['unit_id']);
        $data['unit'] = $unit->name;

        return $data;
    }

    private function storeImage(Request $request): ?string
    {
        if (! $request->hasFile('photo')) {
            return null;
        }

        $file = $request->file('photo');
        $dir = public_path('assets/products');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg');
        $filename = 'prod_'.uniqid('', true).'.'.$ext;
        $file->move($dir, $filename);

        return 'assets/products/'.$filename;
    }

    private function nextSku(): string
    {
        $max = Product::query()->pluck('sku')->map(fn ($sku) => (int) str_replace('PRD-', '', $sku))->max();

        return 'PRD-'.str_pad((string) (($max ?: 0) + 1), 2, '0', STR_PAD_LEFT);
    }
}
