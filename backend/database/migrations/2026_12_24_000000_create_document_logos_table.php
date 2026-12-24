<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Logo kop PDF yang diunggah Admin. Slot tanpa baris memakai file bawaan di public/brand.
        Schema::create('document_logos', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('slot', 30)->unique();
            // Path relatif pada disk "local" (storage/app/private).
            $table->string('path');
            $table->foreignUuid('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_logos');
    }
};
