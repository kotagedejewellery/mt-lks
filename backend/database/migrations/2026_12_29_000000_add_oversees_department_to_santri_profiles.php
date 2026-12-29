<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('santri_profiles', function (Blueprint $table): void {
            // Mentor dengan akses ini (misalnya owner) dapat melihat seluruh kelompok di brand-nya sendiri.
            $table->boolean('oversees_department')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('santri_profiles', function (Blueprint $table): void {
            $table->dropColumn('oversees_department');
        });
    }
};
