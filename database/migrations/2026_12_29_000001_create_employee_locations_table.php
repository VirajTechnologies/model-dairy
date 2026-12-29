<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->decimal('last_lat', 10, 7)->nullable()->after('printer_status');
            $table->decimal('last_lng', 10, 7)->nullable()->after('last_lat');
            $table->unsignedInteger('last_accuracy')->nullable()->after('last_lng');
            $table->timestamp('last_location_at')->nullable()->after('last_accuracy');
        });

        Schema::create('employee_locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->decimal('lat', 10, 7);
            $table->decimal('lng', 10, 7);
            $table->unsignedInteger('accuracy')->nullable();
            $table->string('event', 32)->default('ping');
            $table->timestamp('recorded_at')->index();
            $table->timestamps();

            $table->index(['employee_id', 'recorded_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_locations');

        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn(['last_lat', 'last_lng', 'last_accuracy', 'last_location_at']);
        });
    }
};
