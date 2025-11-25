<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Models\Penjual;
use App\Models\Pembeli;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],
            'role' => ['required', 'string', Rule::in([User::ROLE_BUYER, User::ROLE_SELLER])],
            'password' => $this->passwordRules(),

            // Business details (required for both buyer and seller)
            'business_name' => ['required', 'string', 'max:255'],
            'nib' => ['required', 'string', 'max:13'],

            // Seller-specific fields
            'full_business_address' => ['nullable', Rule::requiredIf($input['role'] === User::ROLE_SELLER), 'string'],
            'province' => ['nullable', Rule::requiredIf($input['role'] === User::ROLE_SELLER), 'string', 'max:255'],
            'city_regency' => ['nullable', Rule::requiredIf($input['role'] === User::ROLE_SELLER), 'string', 'max:255'],
            'postal_code' => ['nullable', Rule::requiredIf($input['role'] === User::ROLE_SELLER), 'string', 'max:10'],
            'business_phone' => ['nullable', Rule::requiredIf($input['role'] === User::ROLE_SELLER), 'string', 'max:255'],
            'website_social_media' => ['nullable', 'string', 'max:255'],

            // Buyer-specific fields
            'buyer_delivery_address' => ['nullable', Rule::requiredIf($input['role'] === User::ROLE_BUYER), 'string'],
            'buyer_province' => ['nullable', Rule::requiredIf($input['role'] === User::ROLE_BUYER), 'string', 'max:255'],
            'buyer_city_regency' => ['nullable', Rule::requiredIf($input['role'] === User::ROLE_BUYER), 'string', 'max:255'],
            'buyer_postal_code' => ['nullable', Rule::requiredIf($input['role'] === User::ROLE_BUYER), 'string', 'max:10'],
            'buyer_phone' => ['nullable', Rule::requiredIf($input['role'] === User::ROLE_BUYER), 'string', 'max:255'],
        ])->validate();

        // Create user account
        $user = User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'role' => $input['role'],
            'password' => $input['password'],
            'status_akun' => $input['role'] === User::ROLE_SELLER ? User::STATUS_PENDING : User::STATUS_ACTIVE,
        ]);

        // Create corresponding business profile based on role
        if ($input['role'] === User::ROLE_SELLER) {
            Penjual::create([
                'id_akun' => $user->id,
                'nama_usaha' => $input['business_name'],
                'nib' => $input['nib'],
                'full_business_address' => $input['full_business_address'],
                'province' => $input['province'],
                'city_regency' => $input['city_regency'],
                'postal_code' => $input['postal_code'],
                'business_phone' => $input['business_phone'],
                'website_social_media' => $input['website_social_media'] ?? null,
                'has_halal' => false, // Default to false, will be updated during verification
                'verification_status' => 'pending', // Pending until certificates uploaded
            ]);
        } elseif ($input['role'] === User::ROLE_BUYER) {
            Pembeli::create([
                'id_akun' => $user->id,
                'nama_usaha_pembeli' => $input['business_name'],
                'nib' => $input['nib'],
                'nama_pic' => $input['name'], // Use registered name as PIC
                'alamat_pengiriman_default' => $input['buyer_delivery_address'] ?? null,
                'province' => $input['buyer_province'] ?? null,
                'city_regency' => $input['buyer_city_regency'] ?? null,
                'postal_code' => $input['buyer_postal_code'] ?? null,
                'nomor_telepon_usaha' => $input['buyer_phone'] ?? null,
            ]);
        }

        return $user;
    }
}
