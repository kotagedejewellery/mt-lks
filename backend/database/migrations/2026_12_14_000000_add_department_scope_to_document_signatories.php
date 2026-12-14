<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Pejabat dokumen per brand. Baris lama (department_id kosong) tetap menjadi pejabat pusat dan tidak diubah;
 * baris brand hanya berisi jabatan yang diatur khusus, jabatan lain mengikuti pusat.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('document_signatories', function (Blueprint $table): void {
            $table->foreignUuid('department_id')->nullable()->after('id')->constrained('departments')->cascadeOnDelete();
            $table->dropUnique(['role']);
            $table->unique(['department_id', 'role']);
        });
        // NULL tidak dianggap sama oleh indeks unik biasa, jadi keunikan jabatan pusat dijaga indeks parsial.
        DB::statement('CREATE UNIQUE INDEX document_signatories_central_role_unique ON document_signatories (role) WHERE department_id IS NULL');

        Schema::table('lks_periods', function (Blueprint $table): void {
            // Pejabat efektif tiap brand saat periode diaktifkan; kosong pada periode lama sehingga dokumennya tetap memakai snapshot pusat.
            $table->jsonb('department_signatories_snapshot')->nullable();
        });
    }

    public function down(): void
    {
        if (DB::table('document_signatories')->whereNotNull('department_id')->exists()) {
            throw new RuntimeException('Pejabat brand sudah tersimpan; rollback dibatalkan agar data tersebut tidak hilang.');
        }

        Schema::table('lks_periods', function (Blueprint $table): void {
            $table->dropColumn('department_signatories_snapshot');
        });
        DB::statement('DROP INDEX IF EXISTS document_signatories_central_role_unique');
        Schema::table('document_signatories', function (Blueprint $table): void {
            $table->dropUnique(['department_id', 'role']);
            $table->dropConstrainedForeignId('department_id');
            $table->unique('role');
        });
    }
};
