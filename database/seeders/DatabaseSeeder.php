<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductUnit;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'admin@kothasphani.com'],
            ['name' => 'Admin Manager', 'password' => 'Admin@123']
        );

        foreach (Setting::defaults() as $key => $value) {
            Setting::query()->firstOrCreate(['key' => $key], ['value' => $value]);
        }

        foreach (['Milk', 'Instant Food'] as $categoryName) {
            ProductCategory::query()->firstOrCreate(
                ['name' => $categoryName],
                ['code' => ProductCategory::nextCode(), 'status' => 'Active']
            );
        }

        foreach (['1 kg', '10 pc', '15 pc', '20 pc', '100 g', '250 g', '500 g'] as $unitName) {
            ProductUnit::query()->firstOrCreate(
                ['name' => $unitName],
                ['code' => ProductUnit::nextCode(), 'status' => 'Active']
            );
        }

        $category = ProductCategory::query()->where('name', 'Instant Food')->first();
        $units = ProductUnit::query()->pluck('id', 'name');

        foreach ([
            ['sku' => 'PRD-01', 'name' => 'Dosa', 'unit' => '1 kg', 'mrp' => 60, 'price' => 40],
            ['sku' => 'PRD-02', 'name' => 'Idly', 'unit' => '1 kg', 'mrp' => 60, 'price' => 40],
            ['sku' => 'PRD-03', 'name' => 'Poori', 'unit' => '10 pc', 'mrp' => 65, 'price' => 40],
            ['sku' => 'PRD-04', 'name' => 'Chapati', 'unit' => '10 pc', 'mrp' => 65, 'price' => 40],
            ['sku' => 'PRD-05', 'name' => 'Pulka', 'unit' => '15 pc', 'mrp' => 65, 'price' => 40],
            ['sku' => 'PRD-06', 'name' => 'Chitti Poori', 'unit' => '20 pc', 'mrp' => 70, 'price' => 45],
            ['sku' => 'PRD-07', 'name' => 'Jonna Chapati', 'unit' => '10 pc', 'mrp' => 75, 'price' => 50],
            ['sku' => 'PRD-08', 'name' => 'Raagi Chapati', 'unit' => '10 pc', 'mrp' => 75, 'price' => 50],
            ['sku' => 'PRD-09', 'name' => 'Methi Chapati', 'unit' => '10 pc', 'mrp' => 75, 'price' => 50],
            ['sku' => 'PRD-10', 'name' => 'Multigrain Chapati', 'unit' => '10 pc', 'mrp' => 75, 'price' => 50],
            ['sku' => 'PRD-11', 'name' => 'Porata', 'unit' => '10 pc', 'mrp' => 80, 'price' => 55],
            ['sku' => 'PRD-12', 'name' => 'Wheat Porata', 'unit' => '10 pc', 'mrp' => 90, 'price' => 65],
            ['sku' => 'PRD-13', 'name' => 'Vada', 'unit' => '500 g', 'mrp' => 65, 'price' => 50],
            ['sku' => 'PRD-14', 'name' => 'Papad', 'unit' => '15 pc', 'mrp' => 30, 'price' => 12],
            ['sku' => 'PRD-15', 'name' => 'Ullavacharu', 'unit' => '100 g', 'mrp' => 42, 'price' => 26],
            ['sku' => 'PRD-16', 'name' => 'Ullavacharu', 'unit' => '250 g', 'mrp' => 105, 'price' => 60],
            ['sku' => 'PRD-17', 'name' => 'Karam Podi', 'unit' => '100 g', 'mrp' => 30, 'price' => 20],
            ['sku' => 'PRD-18', 'name' => 'SP Karam Podi', 'unit' => '100 g', 'mrp' => 60, 'price' => 35],
        ] as $product) {
            Product::query()->firstOrCreate(
                ['sku' => $product['sku']],
                [
                    'name' => $product['name'],
                    'category' => $category?->name ?? 'Instant Food',
                    'category_id' => $category?->id,
                    'unit' => $product['unit'],
                    'unit_id' => $units[$product['unit']] ?? null,
                    'mrp' => $product['mrp'],
                    'price' => $product['price'],
                    'status' => 'In Stock',
                    'availability' => 'Active',
                ]
            );
        }

        foreach (ProductCategory::query()->get() as $item) {
            Product::query()->where('category', $item->name)->whereNull('category_id')->update(['category_id' => $item->id]);
        }

        foreach (ProductUnit::query()->get() as $item) {
            Product::query()->where('unit', $item->name)->whereNull('unit_id')->update(['unit_id' => $item->id]);
        }
    }
}
