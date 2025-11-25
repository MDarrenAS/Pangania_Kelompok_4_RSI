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
        Schema::create('logistik', function (Blueprint $table) {
            $table->foreignId('id_pengiriman')->primary()->constrained('pengiriman', 'id_pengiriman')->onDelete('cascade');
            $table->string('id_pemesanan', 10);
            $table->string('lokasi_terkini', 100)->nullable();
            $table->string('status_pengiriman', 30);
            $table->timestamps();

            $table->foreign('id_pemesanan')->references('id_pesanan')->on('pesanan')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logistik');
    }
};
