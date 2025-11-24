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
    Schema::create('items', function (Blueprint $table) {
        $table->id();
        
        // Ini kolom-kolom sesuai formulir kamu:
        $table->string('name');         // Untuk "Nama Item"
        $table->text('description');    // Untuk "Deskripsi"
        $table->integer('price');       // Untuk "Harga"
        $table->integer('stock');       // Untuk "Stok"
        
        $table->timestamps(); // Untuk mencatat kapan dibuat/diedit
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
