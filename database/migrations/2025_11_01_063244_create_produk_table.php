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
        Schema::create('produk', function (Blueprint $table) {
            $table->string('id_produk', 10)->primary();
            $table->foreignId('id_penjual')->constrained('penjual', 'id_penjual')->onDelete('cascade');
            $table->foreignId('id_kategori_produk')->constrained('kategori_produk', 'id_kategori_produk')->onDelete('restrict');
            $table->string('nama_produk', 255);
            $table->text('deskripsi_produk')->nullable();
            $table->string('foto_produk', 255)->nullable();
            $table->unsignedBigInteger('harga');
            $table->string('satuan', 15);
            $table->unsignedInteger('stok')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
