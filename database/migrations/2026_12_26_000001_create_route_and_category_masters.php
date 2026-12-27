<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('route_masters', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name')->unique();
            $table->string('status')->default('Active');
            $table->timestamps();
        });

        Schema::create('product_categories', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name')->unique();
            $table->string('status')->default('Active');
            $table->timestamps();
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->foreignId('route_id')->nullable()->after('pin')->constrained('route_masters')->nullOnDelete();
        });

        Schema::table('shops', function (Blueprint $table) {
            $table->foreignId('route_id')->nullable()->after('address')->constrained('route_masters')->nullOnDelete();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->after('name')->constrained('product_categories')->nullOnDelete();
        });

        $now = now();
        $routeNames = collect()
            ->merge(DB::table('employees')->whereNotNull('route')->pluck('route'))
            ->merge(DB::table('shops')->whereNotNull('route')->pluck('route'))
            ->map(fn ($name) => trim((string) $name))
            ->filter()
            ->unique()
            ->values();

        foreach ($routeNames as $index => $name) {
            $id = DB::table('route_masters')->insertGetId([
                'code' => 'RT-'.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                'name' => $name,
                'status' => 'Active',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            DB::table('employees')->where('route', $name)->update(['route_id' => $id]);
            DB::table('shops')->where('route', $name)->update(['route_id' => $id]);
        }

        $categoryNames = DB::table('products')->whereNotNull('category')->pluck('category')
            ->map(fn ($name) => trim((string) $name))
            ->filter()
            ->unique()
            ->values();

        foreach ($categoryNames as $index => $name) {
            $id = DB::table('product_categories')->insertGetId([
                'code' => 'CAT-'.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                'name' => $name,
                'status' => 'Active',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            DB::table('products')->where('category', $name)->update(['category_id' => $id]);
        }
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropConstrainedForeignId('category_id');
        });
        Schema::table('shops', function (Blueprint $table) {
            $table->dropConstrainedForeignId('route_id');
        });
        Schema::table('employees', function (Blueprint $table) {
            $table->dropConstrainedForeignId('route_id');
        });
        Schema::dropIfExists('product_categories');
        Schema::dropIfExists('route_masters');
    }
};
