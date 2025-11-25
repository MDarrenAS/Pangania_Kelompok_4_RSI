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
        Schema::create('voucher', function (Blueprint $table) {
            $table->id('id_voucher');
            $table->string('kode_voucher')->unique();
            $table->string('nama_voucher');
            $table->text('deskripsi')->nullable();
            $table->enum('tipe_diskon', ['percentage', 'fixed']); // Persentase atau nominal tetap
            $table->decimal('nilai_diskon', 10, 2); // Nilai diskon
            $table->decimal('minimum_pembelian', 15, 2)->default(0); // Minimum pembelian untuk menggunakan voucher
            $table->decimal('maksimum_diskon', 15, 2)->nullable(); // Maksimum diskon (untuk tipe percentage)
            $table->integer('kuota')->nullable(); // Jumlah voucher yang tersedia
            $table->integer('digunakan')->default(0); // Jumlah voucher yang sudah digunakan
            $table->dateTime('tanggal_mulai'); // Tanggal mulai berlaku
            $table->dateTime('tanggal_berakhir'); // Tanggal berakhir
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voucher');
    }
};
