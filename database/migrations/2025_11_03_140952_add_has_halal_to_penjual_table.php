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
        Schema::table('penjual', function (Blueprint $table) {
            $table->boolean('has_halal')->default(false)->after('halal_certificate');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penjual', function (Blueprint $table) {
            $table->dropColumn('has_halal');
        });
    }
};
