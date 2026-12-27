<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            $table->string('city')->nullable()->after('phone');
        });

        DB::table('shops')->whereNull('city')->update([
            'city' => DB::raw('area'),
        ]);
        DB::table('shops')->where(function ($query) {
            $query->whereNull('address')->orWhere('address', '');
        })->update([
            'address' => DB::raw('area'),
        ]);

        Schema::table('shops', function (Blueprint $table) {
            $table->text('address')->nullable()->change();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->decimal('mrp', 10, 2)->nullable()->after('unit');
        });

        DB::table('products')->whereNull('mrp')->update([
            'mrp' => DB::raw('price'),
        ]);

        Schema::table('collections', function (Blueprint $table) {
            $table->foreignId('employee_id')->nullable()->after('user_id')->constrained('employees')->nullOnDelete();
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->dropConstrainedForeignId('route_id');
            $table->dropColumn('route');
        });

        Schema::table('shops', function (Blueprint $table) {
            $table->dropConstrainedForeignId('route_id');
            $table->dropColumn(['route', 'area', 'discount_tier']);
        });

        Schema::dropIfExists('route_masters');
    }

    public function down(): void
    {
        Schema::create('route_masters', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name')->unique();
            $table->string('status')->default('Active');
            $table->timestamps();
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->string('route')->nullable()->after('pin');
            $table->foreignId('route_id')->nullable()->after('route')->constrained('route_masters')->nullOnDelete();
        });

        Schema::table('shops', function (Blueprint $table) {
            $table->string('area')->nullable()->after('phone');
            $table->string('route')->nullable()->after('address');
            $table->foreignId('route_id')->nullable()->after('route')->constrained('route_masters')->nullOnDelete();
            $table->string('discount_tier')->default('Standard')->after('employee_id');
        });

        DB::table('shops')->update(['area' => DB::raw('city')]);

        Schema::table('shops', function (Blueprint $table) {
            $table->string('address')->nullable()->change();
            $table->dropColumn('city');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('mrp');
        });

        Schema::table('collections', function (Blueprint $table) {
            $table->dropConstrainedForeignId('employee_id');
        });
    }
};
