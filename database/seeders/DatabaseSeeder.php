<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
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

        foreach ([
            ['code' => 'CAT-01', 'name' => 'Milk'],
            ['code' => 'CAT-02', 'name' => 'Instant Food'],
        ] as $category) {
            ProductCategory::query()->firstOrCreate(
                ['name' => $category['name']],
                ['code' => $category['code'], 'status' => 'Active']
            );
        }

        foreach (ProductCategory::query()->get() as $category) {
            Product::query()->where('category', $category->name)->whereNull('category_id')->update(['category_id' => $category->id]);
        }
    }
}
