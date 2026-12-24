<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('departments', function (Blueprint $table): void {
            // Logo mitra (kanan kop PDF individu) khusus brand; kosong berarti mengikuti logo mitra pusat.
            $table->string('partner_logo_path')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('departments', function (Blueprint $table): void {
            $table->dropColumn('partner_logo_path');
        });
    }
};
