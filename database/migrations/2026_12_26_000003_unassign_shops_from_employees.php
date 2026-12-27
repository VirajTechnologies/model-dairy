<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('shops')->update(['employee_id' => null]);
    }

    public function down(): void
    {
        // Shop assignment was removed; previous employee links are not restored.
    }
};
