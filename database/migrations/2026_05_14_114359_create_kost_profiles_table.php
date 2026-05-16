<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kost_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name');             // Untuk Nama Kost
            $table->string('address');          // Untuk Alamat Lengkap
            $table->string('phone');            // Untuk Nomor WhatsApp/HP
            $table->text('rules')->nullable();  // Untuk Aturan Kost (nullable artinya boleh kosong)
            $table->timestamps();               // Otomatis buat created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kost_profiles');
    }
};