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
        Schema::create('pesanan', function (Blueprint $table) {
            $table->string('id_pesanan', 10)->primary();
            $table->foreignId('id_pembeli')->constrained('pembeli', 'id_pembeli')->onDelete('cascade');
            $table->timestamp('tanggal_pesanan')->useCurrent();
            $table->unsignedBigInteger('total_harga');
            $table->string('status_pesanan', 20);
            $table->foreignId('id_pengiriman')->nullable()->constrained('pengiriman', 'id_pengiriman')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
