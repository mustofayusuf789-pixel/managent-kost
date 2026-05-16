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
    Schema::create('rooms', function (Blueprint $table) {
        $table->id();
        $table->string('room_number')->unique(); // Nomor kamar unik
        $table->enum('type', ['Regular', 'VIP']); // Pilihan tipe
        $table->integer('price'); // Harga kamar
        $table->enum('status', ['Tersedia', 'Terisi'])->default('Tersedia'); // Status otomatis
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
