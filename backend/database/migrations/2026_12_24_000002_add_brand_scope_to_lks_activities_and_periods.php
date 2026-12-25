<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Kolom baru bersifat nullable: null berarti berlaku untuk semua brand, sehingga data lama tidak berubah.
    public function up(): void
    {
        Schema::table('lks_activities', function (Blueprint $table): void {
            $table->jsonb('default_applicable_department_ids')->nullable();
        });

        Schema::table('period_activities', function (Blueprint $table): void {
            $table->jsonb('applicable_department_ids')->nullable();
        });

        Schema::table('lks_periods', function (Blueprint $table): void {
            $table->jsonb('department_passing_thresholds')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('lks_periods', function (Blueprint $table): void {
            $table->dropColumn('department_passing_thresholds');
        });

        Schema::table('period_activities', function (Blueprint $table): void {
            $table->dropColumn('applicable_department_ids');
        });

        Schema::table('lks_activities', function (Blueprint $table): void {
            $table->dropColumn('default_applicable_department_ids');
        });
    }
};
