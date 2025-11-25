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
        // Add fields to penjual table
        Schema::table('penjual', function (Blueprint $table) {
            $table->string('nib', 13)->nullable()->after('nomor_telepon'); // Business legality (NIB)
            $table->text('full_business_address')->nullable()->after('nib');
            $table->string('province')->nullable()->after('full_business_address');
            $table->string('city_regency')->nullable()->after('province');
            $table->string('postal_code', 10)->nullable()->after('city_regency');
            $table->string('business_phone')->nullable()->after('postal_code');
            $table->string('website_social_media')->nullable()->after('business_phone');

            // Verification documents
            $table->string('food_safety_certificate')->nullable()->after('website_social_media');
            $table->string('halal_certificate')->nullable()->after('food_safety_certificate');
            $table->string('other_certificates')->nullable()->after('halal_certificate');

            // Verification status
            $table->enum('verification_status', ['pending', 'approved', 'rejected'])->default('pending')->after('other_certificates');
            $table->text('verification_notes')->nullable()->after('verification_status');
        });

        // Add NIB to pembeli table
        Schema::table('pembeli', function (Blueprint $table) {
            $table->string('nib', 13)->nullable()->after('nomor_telepon_usaha');
        });
    }

    public function down(): void
    {
        Schema::table('penjual', function (Blueprint $table) {
            $table->dropColumn([
                'nib',
                'full_business_address',
                'province',
                'city_regency',
                'postal_code',
                'business_phone',
                'website_social_media',
                'food_safety_certificate',
                'halal_certificate',
                'other_certificates',
                'verification_status',
                'verification_notes'
            ]);
        });

        Schema::table('pembeli', function (Blueprint $table) {
            $table->dropColumn('nib');
        });
    }
};
