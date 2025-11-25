<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('images/LOGO 4.png') }}" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #F8F5F2;
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
        }

        .container {
            display: flex;
            width: 100%;
            max-width: 1440px;
            margin: 0 auto;
        }

        .left-section {
            flex: 1;
            padding: 80px 115px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            zoom: 0.9;
        }

        .right-section {
            width: 720px;
            height: 100vh;
            background: url('{{ asset('images/Frame 81.png') }}') center/cover;
            border-top-left-radius: 100px;
            border-bottom-left-radius: 100px;
            position: sticky;
            top: 0;
        }

        h1 {
            font-size: 37.15px;
            font-weight: 500;
            color: black;
            margin-bottom: 12px;
        }

        .subtitle {
            font-size: 18.58px;
            font-weight: 500;
            color: black;
            margin-bottom: 40px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        label {
            display: block;
            font-size: 16.25px;
            font-weight: 500;
            color: black;
            margin-bottom: 8px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="tel"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            max-width: 469px;
            padding: 11.61px;
            border: 1.29px solid #D9D9D9;
            border-radius: 11.61px;
            font-family: 'Poppins', sans-serif;
            font-size: 11.61px;
            font-weight: 500;
            outline: none;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        input[type="tel"]:focus,
        input[type="number"]:focus,
        select:focus,
        textarea:focus {
            border-color: #078080;
        }

        input::placeholder,
        textarea::placeholder {
            color: #D9D9D9;
        }

        select {
            background: white;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        .required-mark {
            color: #FF3A44;
        }

        .form-section-title {
            font-size: 18px;
            font-weight: 600;
            color: #078080;
            margin-top: 24px;
            margin-bottom: 16px;
            padding-bottom: 8px;
            border-bottom: 2px solid #078080;
        }

        .business-fields {
            animation: fadeIn 0.3s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .signup-btn {
            width: 100%;
            max-width: 469px;
            padding: 11.61px;
            background: #078080;
            color: white;
            font-size: 15.09px;
            font-weight: 700;
            border: none;
            border-radius: 11.61px;
            cursor: pointer;
            transition: background 0.3s;
            margin-bottom: 24px;
        }

        .signup-btn:hover {
            background: #066666;
        }

        .social-buttons {
            display: flex;
            gap: 29.67px;
            margin-bottom: 24px;
        }

        .social-btn {
            padding: 5.16px 25.80px;
            border: 1.29px solid #D9D9D9;
            border-radius: 12.90px;
            background: white;
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .social-btn:hover {
            border-color: #078080;
            transform: translateY(-2px);
        }

        .social-btn span {
            font-size: 13.93px;
            font-weight: 500;
            color: black;
        }

        .signin-link {
            font-size: 16.25px;
            font-weight: 500;
            margin-top: 20px;
        }

        .signin-link a {
            color: #DEAE0F;
            text-decoration: underline;
        }

        .error-message {
            color: #FF3A44;
            font-size: 11px;
            margin-top: 4px;
        }

        @media (max-width: 1200px) {
            .right-section {
                display: none;
            }

            .left-section {
                padding: 60px 40px;
            }
        }

        @media (max-width: 600px) {
            .left-section {
                padding: 40px 20px;
            }

            h1 {
                font-size: 32px;
            }

            .subtitle {
                font-size: 16px;
            }

            .social-buttons {
                flex-direction: column;
                gap: 16px;
            }

            .social-btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container" x-data="{ role: 'buyer' }">
        <div class="left-section">
            <h1>Create an account</h1>
            <p class="subtitle">Enter your details below to create your account</p>

            <form method="POST" action="{{ route('register.store') }}">
                @csrf

                <!-- Basic Information -->
                <div class="form-group">
                    <label for="name">Full Name <span class="required-mark">*</span></label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Enter your full name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                    >
                    @error('name')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email address <span class="required-mark">*</span></label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        value="{{ old('email') }}"
                        required
                    >
                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="role">Register as <span class="required-mark">*</span></label>
                    <select
                        id="role"
                        name="role"
                        required
                        x-model="role"
                    >
                        <option value="buyer">Buyer</option>
                        <option value="seller">Seller</option>
                    </select>
                    @error('role')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password <span class="required-mark">*</span></label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >
                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm Password <span class="required-mark">*</span></label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Confirm your password"
                        required
                    >
                    @error('password_confirmation')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Business Details Section -->
                <div class="business-fields" x-show="role === 'buyer' || role === 'seller'" x-cloak>
                    <div class="form-section-title">Business Information</div>

                    <div class="form-group">
                        <label for="business_name">Business Name <span class="required-mark">*</span></label>
                        <input
                            type="text"
                            id="business_name"
                            name="business_name"
                            placeholder="Enter your business name"
                            value="{{ old('business_name') }}"
                            :required="role === 'buyer' || role === 'seller'"
                        >
                        @error('business_name')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="nib">NIB (Business Legality Number) <span class="required-mark">*</span></label>
                        <input
                            type="text"
                            id="nib"
                            name="nib"
                            placeholder="Enter 13-digit NIB"
                            value="{{ old('nib') }}"
                            maxlength="13"
                            :required="role === 'buyer' || role === 'seller'"
                        >
                        <small style="color: #666; font-size: 10px;">Maximum 13 characters</small>
                        @error('nib')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Seller-Specific Fields -->
                <div class="business-fields" x-show="role === 'seller'" x-cloak>
                    <div class="form-group">
                        <label for="full_business_address">Full Business Address <span class="required-mark">*</span></label>
                        <textarea
                            id="full_business_address"
                            name="full_business_address"
                            placeholder="Enter complete business address"
                            :required="role === 'seller'"
                        >{{ old('full_business_address') }}</textarea>
                        @error('full_business_address')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="province">Province <span class="required-mark">*</span></label>
                        <select
                            id="province"
                            name="province"
                            :required="role === 'seller'"
                        >
                            <option value="">Select Province</option>
                            <option value="Aceh" {{ old('province') == 'Aceh' ? 'selected' : '' }}>Aceh</option>
                            <option value="Bali" {{ old('province') == 'Bali' ? 'selected' : '' }}>Bali</option>
                            <option value="Banten" {{ old('province') == 'Banten' ? 'selected' : '' }}>Banten</option>
                            <option value="Bengkulu" {{ old('province') == 'Bengkulu' ? 'selected' : '' }}>Bengkulu</option>
                            <option value="DI Yogyakarta" {{ old('province') == 'DI Yogyakarta' ? 'selected' : '' }}>DI Yogyakarta</option>
                            <option value="DKI Jakarta" {{ old('province') == 'DKI Jakarta' ? 'selected' : '' }}>DKI Jakarta</option>
                            <option value="Gorontalo" {{ old('province') == 'Gorontalo' ? 'selected' : '' }}>Gorontalo</option>
                            <option value="Jambi" {{ old('province') == 'Jambi' ? 'selected' : '' }}>Jambi</option>
                            <option value="Jawa Barat" {{ old('province') == 'Jawa Barat' ? 'selected' : '' }}>Jawa Barat</option>
                            <option value="Jawa Tengah" {{ old('province') == 'Jawa Tengah' ? 'selected' : '' }}>Jawa Tengah</option>
                            <option value="Jawa Timur" {{ old('province') == 'Jawa Timur' ? 'selected' : '' }}>Jawa Timur</option>
                            <option value="Kalimantan Barat" {{ old('province') == 'Kalimantan Barat' ? 'selected' : '' }}>Kalimantan Barat</option>
                            <option value="Kalimantan Selatan" {{ old('province') == 'Kalimantan Selatan' ? 'selected' : '' }}>Kalimantan Selatan</option>
                            <option value="Kalimantan Tengah" {{ old('province') == 'Kalimantan Tengah' ? 'selected' : '' }}>Kalimantan Tengah</option>
                            <option value="Kalimantan Timur" {{ old('province') == 'Kalimantan Timur' ? 'selected' : '' }}>Kalimantan Timur</option>
                            <option value="Kalimantan Utara" {{ old('province') == 'Kalimantan Utara' ? 'selected' : '' }}>Kalimantan Utara</option>
                            <option value="Kepulauan Bangka Belitung" {{ old('province') == 'Kepulauan Bangka Belitung' ? 'selected' : '' }}>Kepulauan Bangka Belitung</option>
                            <option value="Kepulauan Riau" {{ old('province') == 'Kepulauan Riau' ? 'selected' : '' }}>Kepulauan Riau</option>
                            <option value="Lampung" {{ old('province') == 'Lampung' ? 'selected' : '' }}>Lampung</option>
                            <option value="Maluku" {{ old('province') == 'Maluku' ? 'selected' : '' }}>Maluku</option>
                            <option value="Maluku Utara" {{ old('province') == 'Maluku Utara' ? 'selected' : '' }}>Maluku Utara</option>
                            <option value="Nusa Tenggara Barat" {{ old('province') == 'Nusa Tenggara Barat' ? 'selected' : '' }}>Nusa Tenggara Barat</option>
                            <option value="Nusa Tenggara Timur" {{ old('province') == 'Nusa Tenggara Timur' ? 'selected' : '' }}>Nusa Tenggara Timur</option>
                            <option value="Papua" {{ old('province') == 'Papua' ? 'selected' : '' }}>Papua</option>
                            <option value="Papua Barat" {{ old('province') == 'Papua Barat' ? 'selected' : '' }}>Papua Barat</option>
                            <option value="Riau" {{ old('province') == 'Riau' ? 'selected' : '' }}>Riau</option>
                            <option value="Sulawesi Barat" {{ old('province') == 'Sulawesi Barat' ? 'selected' : '' }}>Sulawesi Barat</option>
                            <option value="Sulawesi Selatan" {{ old('province') == 'Sulawesi Selatan' ? 'selected' : '' }}>Sulawesi Selatan</option>
                            <option value="Sulawesi Tengah" {{ old('province') == 'Sulawesi Tengah' ? 'selected' : '' }}>Sulawesi Tengah</option>
                            <option value="Sulawesi Tenggara" {{ old('province') == 'Sulawesi Tenggara' ? 'selected' : '' }}>Sulawesi Tenggara</option>
                            <option value="Sulawesi Utara" {{ old('province') == 'Sulawesi Utara' ? 'selected' : '' }}>Sulawesi Utara</option>
                            <option value="Sumatera Barat" {{ old('province') == 'Sumatera Barat' ? 'selected' : '' }}>Sumatera Barat</option>
                            <option value="Sumatera Selatan" {{ old('province') == 'Sumatera Selatan' ? 'selected' : '' }}>Sumatera Selatan</option>
                            <option value="Sumatera Utara" {{ old('province') == 'Sumatera Utara' ? 'selected' : '' }}>Sumatera Utara</option>
                        </select>
                        @error('province')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="city_regency">City/Regency <span class="required-mark">*</span></label>
                        <input
                            type="text"
                            id="city_regency"
                            name="city_regency"
                            placeholder="Enter city or regency"
                            value="{{ old('city_regency') }}"
                            :required="role === 'seller'"
                        >
                        @error('city_regency')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="postal_code">Postal Code <span class="required-mark">*</span></label>
                        <input
                            type="text"
                            id="postal_code"
                            name="postal_code"
                            placeholder="Enter postal code"
                            value="{{ old('postal_code') }}"
                            maxlength="10"
                            :required="role === 'seller'"
                        >
                        @error('postal_code')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="business_phone">Business Phone <span class="required-mark">*</span></label>
                        <input
                            type="tel"
                            id="business_phone"
                            name="business_phone"
                            placeholder="Enter business phone number"
                            value="{{ old('business_phone') }}"
                            :required="role === 'seller'"
                        >
                        @error('business_phone')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="website_social_media">Website/Social Media (Optional)</label>
                        <input
                            type="text"
                            id="website_social_media"
                            name="website_social_media"
                            placeholder="Enter website or social media link"
                            value="{{ old('website_social_media') }}"
                        >
                        @error('website_social_media')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Buyer-Specific Fields -->
                <div class="business-fields" x-show="role === 'buyer'" x-cloak>
                    <div class="form-group">
                        <label for="buyer_delivery_address">Default Delivery Address <span class="required-mark">*</span></label>
                        <textarea
                            id="buyer_delivery_address"
                            name="buyer_delivery_address"
                            placeholder="Enter complete delivery address"
                            :required="role === 'buyer'"
                        >{{ old('buyer_delivery_address') }}</textarea>
                        @error('buyer_delivery_address')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="buyer_province">Province <span class="required-mark">*</span></label>
                        <select
                            id="buyer_province"
                            name="buyer_province"
                            :required="role === 'buyer'"
                        >
                            <option value="">Select Province</option>
                            <option value="Aceh" {{ old('buyer_province') == 'Aceh' ? 'selected' : '' }}>Aceh</option>
                            <option value="Bali" {{ old('buyer_province') == 'Bali' ? 'selected' : '' }}>Bali</option>
                            <option value="Banten" {{ old('buyer_province') == 'Banten' ? 'selected' : '' }}>Banten</option>
                            <option value="Bengkulu" {{ old('buyer_province') == 'Bengkulu' ? 'selected' : '' }}>Bengkulu</option>
                            <option value="DI Yogyakarta" {{ old('buyer_province') == 'DI Yogyakarta' ? 'selected' : '' }}>DI Yogyakarta</option>
                            <option value="DKI Jakarta" {{ old('buyer_province') == 'DKI Jakarta' ? 'selected' : '' }}>DKI Jakarta</option>
                            <option value="Gorontalo" {{ old('buyer_province') == 'Gorontalo' ? 'selected' : '' }}>Gorontalo</option>
                            <option value="Jambi" {{ old('buyer_province') == 'Jambi' ? 'selected' : '' }}>Jambi</option>
                            <option value="Jawa Barat" {{ old('buyer_province') == 'Jawa Barat' ? 'selected' : '' }}>Jawa Barat</option>
                            <option value="Jawa Tengah" {{ old('buyer_province') == 'Jawa Tengah' ? 'selected' : '' }}>Jawa Tengah</option>
                            <option value="Jawa Timur" {{ old('buyer_province') == 'Jawa Timur' ? 'selected' : '' }}>Jawa Timur</option>
                            <option value="Kalimantan Barat" {{ old('buyer_province') == 'Kalimantan Barat' ? 'selected' : '' }}>Kalimantan Barat</option>
                            <option value="Kalimantan Selatan" {{ old('buyer_province') == 'Kalimantan Selatan' ? 'selected' : '' }}>Kalimantan Selatan</option>
                            <option value="Kalimantan Tengah" {{ old('buyer_province') == 'Kalimantan Tengah' ? 'selected' : '' }}>Kalimantan Tengah</option>
                            <option value="Kalimantan Timur" {{ old('buyer_province') == 'Kalimantan Timur' ? 'selected' : '' }}>Kalimantan Timur</option>
                            <option value="Kalimantan Utara" {{ old('buyer_province') == 'Kalimantan Utara' ? 'selected' : '' }}>Kalimantan Utara</option>
                            <option value="Kepulauan Bangka Belitung" {{ old('buyer_province') == 'Kepulauan Bangka Belitung' ? 'selected' : '' }}>Kepulauan Bangka Belitung</option>
                            <option value="Kepulauan Riau" {{ old('buyer_province') == 'Kepulauan Riau' ? 'selected' : '' }}>Kepulauan Riau</option>
                            <option value="Lampung" {{ old('buyer_province') == 'Lampung' ? 'selected' : '' }}>Lampung</option>
                            <option value="Maluku" {{ old('buyer_province') == 'Maluku' ? 'selected' : '' }}>Maluku</option>
                            <option value="Maluku Utara" {{ old('buyer_province') == 'Maluku Utara' ? 'selected' : '' }}>Maluku Utara</option>
                            <option value="Nusa Tenggara Barat" {{ old('buyer_province') == 'Nusa Tenggara Barat' ? 'selected' : '' }}>Nusa Tenggara Barat</option>
                            <option value="Nusa Tenggara Timur" {{ old('buyer_province') == 'Nusa Tenggara Timur' ? 'selected' : '' }}>Nusa Tenggara Timur</option>
                            <option value="Papua" {{ old('buyer_province') == 'Papua' ? 'selected' : '' }}>Papua</option>
                            <option value="Papua Barat" {{ old('buyer_province') == 'Papua Barat' ? 'selected' : '' }}>Papua Barat</option>
                            <option value="Riau" {{ old('buyer_province') == 'Riau' ? 'selected' : '' }}>Riau</option>
                            <option value="Sulawesi Barat" {{ old('buyer_province') == 'Sulawesi Barat' ? 'selected' : '' }}>Sulawesi Barat</option>
                            <option value="Sulawesi Selatan" {{ old('buyer_province') == 'Sulawesi Selatan' ? 'selected' : '' }}>Sulawesi Selatan</option>
                            <option value="Sulawesi Tengah" {{ old('buyer_province') == 'Sulawesi Tengah' ? 'selected' : '' }}>Sulawesi Tengah</option>
                            <option value="Sulawesi Tenggara" {{ old('buyer_province') == 'Sulawesi Tenggara' ? 'selected' : '' }}>Sulawesi Tenggara</option>
                            <option value="Sulawesi Utara" {{ old('buyer_province') == 'Sulawesi Utara' ? 'selected' : '' }}>Sulawesi Utara</option>
                            <option value="Sumatera Barat" {{ old('buyer_province') == 'Sumatera Barat' ? 'selected' : '' }}>Sumatera Barat</option>
                            <option value="Sumatera Selatan" {{ old('buyer_province') == 'Sumatera Selatan' ? 'selected' : '' }}>Sumatera Selatan</option>
                            <option value="Sumatera Utara" {{ old('buyer_province') == 'Sumatera Utara' ? 'selected' : '' }}>Sumatera Utara</option>
                        </select>
                        @error('buyer_province')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="buyer_city_regency">City/Regency <span class="required-mark">*</span></label>
                        <input
                            type="text"
                            id="buyer_city_regency"
                            name="buyer_city_regency"
                            placeholder="Enter city or regency"
                            value="{{ old('buyer_city_regency') }}"
                            :required="role === 'buyer'"
                        >
                        @error('buyer_city_regency')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="buyer_postal_code">Postal Code <span class="required-mark">*</span></label>
                        <input
                            type="text"
                            id="buyer_postal_code"
                            name="buyer_postal_code"
                            placeholder="Enter postal code"
                            value="{{ old('buyer_postal_code') }}"
                            maxlength="10"
                            :required="role === 'buyer'"
                        >
                        @error('buyer_postal_code')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="buyer_phone">Business Phone <span class="required-mark">*</span></label>
                        <input
                            type="tel"
                            id="buyer_phone"
                            name="buyer_phone"
                            placeholder="Enter business phone number"
                            value="{{ old('buyer_phone') }}"
                            :required="role === 'buyer'"
                        >
                        @error('buyer_phone')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="signup-btn">Sign Up</button>
            </form>

            <div class="social-buttons">
                <button type="button" class="social-btn" onclick="alert('Google authentication would be implemented here')">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                    </svg>
                    <span>Sign up with Google</span>
                </button>

                <button type="button" class="social-btn" onclick="alert('Apple authentication would be implemented here')">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M17.05 20.28c-.98.95-2.05.8-3.08.35-1.09-.46-2.09-.48-3.24 0-1.44.62-2.2.44-3.06-.35C2.79 15.25 3.51 7.59 9.05 7.31c1.35.07 2.29.74 3.08.8 1.18-.24 2.31-.93 3.57-.84 1.51.12 2.65.72 3.4 1.8-3.12 1.87-2.38 5.98.48 7.13-.57 1.5-1.31 2.99-2.53 4.08l-.01-.01zM12.03 7.25c-.15-2.23 1.66-4.07 3.74-4.25.29 2.58-2.34 4.5-3.74 4.25z" fill="#000000"/>
                    </svg>
                    <span>Sign up with Apple</span>
                </button>
            </div>

            <p class="signin-link">
                Already have an account? <a href="{{ route('login') }}">Sign In</a>
            </p>
        </div>

        <div class="right-section"></div>
    </div>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</body>
</html>
