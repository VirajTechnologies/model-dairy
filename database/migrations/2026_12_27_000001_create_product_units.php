<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_units', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name')->unique();
            $table->string('status')->default('Active');
            $table->timestamps();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('unit_id')->nullable()->after('category_id')->constrained('product_units')->nullOnDelete();
        });

        $demoSkus = [
            'PRD-01' => 'Full Cream Milk',
            'PRD-02' => 'Toned Milk',
            'PRD-03' => 'Double Toned Milk',
            'PRD-04' => 'Fresh Farm Curd',
            'PRD-05' => 'Masala Buttermilk',
            'PRD-06' => 'Instant Poha Cup',
            'PRD-07' => 'Instant Upma Mix',
            'PRD-08' => 'Instant Idli & Dosa Batter',
            'PRD-09' => 'Ready-to-Eat Paneer Masala',
        ];

        foreach ($demoSkus as $oldSku => $name) {
            $newSku = 'PRD-1'.substr($oldSku, -2);
            DB::table('products')
                ->where('sku', $oldSku)
                ->where('name', $name)
                ->update(['sku' => $newSku]);
        }

        $now = now();
        $unitNames = DB::table('products')->whereNotNull('unit')->pluck('unit')
            ->map(fn ($name) => trim((string) $name))
            ->filter()
            ->unique()
            ->values();

        foreach ($unitNames as $index => $name) {
            $id = DB::table('product_units')->insertGetId([
                'code' => 'UNT-'.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                'name' => $name,
                'status' => 'Active',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            DB::table('products')->where('unit', $name)->update(['unit_id' => $id]);
        }
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropConstrainedForeignId('unit_id');
        });
        Schema::dropIfExists('product_units');
    }
};
