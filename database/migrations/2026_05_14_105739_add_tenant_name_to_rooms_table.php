<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk tambah kolom.
     */
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            // Kita tambah kolom tenant_name setelah kolom status
            // nullable() artinya boleh dikosongkan kalau kamar belum ada yang nempatin
            $table->string('tenant_name')->nullable()->after('status');
        });
    }

    /**
     * Batalkan migrasi (rollback).
     */
    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn('tenant_name');
        });
    }
};