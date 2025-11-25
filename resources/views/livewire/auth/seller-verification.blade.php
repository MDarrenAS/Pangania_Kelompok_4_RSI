<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Verification - {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('images/LOGO 4.png') }}" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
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

        .required-mark {
            color: #FF3A44;
        }

        .file-input-wrapper {
            position: relative;
            width: 100%;
            max-width: 469px;
        }

        input[type="file"] {
            width: 100%;
            padding: 11.61px;
            border: 1.29px solid #D9D9D9;
            border-radius: 11.61px;
            font-family: 'Poppins', sans-serif;
            font-size: 11.61px;
            font-weight: 500;
            outline: none;
            transition: border-color 0.3s;
            background: white;
            cursor: pointer;
        }

        input[type="file"]:focus {
            border-color: #078080;
        }

        input[type="file"]::file-selector-button {
            padding: 8px 16px;
            background: #078080;
            color: white;
            border: none;
            border-radius: 6px;
            font-family: 'Poppins', sans-serif;
            font-size: 11px;
            font-weight: 500;
            cursor: pointer;
            margin-right: 12px;
        }

        input[type="file"]::file-selector-button:hover {
            background: #066666;
        }

        .file-info {
            font-size: 10px;
            color: #666;
            margin-top: 4px;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }

        .checkbox-group input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
            accent-color: #078080;
        }

        .checkbox-group label {
            margin: 0;
            cursor: pointer;
            font-size: 16.25px;
        }

        .submit-btn {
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
            margin-top: 24px;
        }

        .submit-btn:hover {
            background: #066666;
        }

        .skip-link {
            text-align: center;
            margin-top: 20px;
        }

        .skip-link a {
            color: #078080;
            text-decoration: underline;
            font-size: 14px;
        }

        .error-message {
            color: #FF3A44;
            font-size: 11px;
            margin-top: 4px;
        }

        .success-message {
            color: #078080;
            font-size: 11px;
            margin-top: 4px;
        }

        .note {
            background: #FFF9E6;
            border-left: 4px solid #DEAE0F;
            padding: 12px 16px;
            margin-bottom: 24px;
            border-radius: 4px;
        }

        .note p {
            font-size: 12px;
            color: #666;
            margin-bottom: 4px;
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
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="left-section">
            <h1>Seller Verification</h1>
            <p class="subtitle">Upload your business certificates to complete registration</p>

            @if(session('success'))
                <div class="note" style="background: #E6F9F9; border-left-color: #078080;">
                    <p style="color: #078080; font-weight: 600;">{{ session('success') }}</p>
                </div>
            @endif

            <div class="note">
                <p><strong>Important:</strong></p>
                <p>• All certificates must be in PDF, JPG, or PNG format</p>
                <p>• Maximum file size: 5MB per file</p>
                <p>• Your account will be reviewed by admin after submission</p>
                <p>• You'll receive an email notification once verified</p>
            </div>

            <form method="POST" action="{{ route('seller.verification.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="food_safety_certificate">
                        Food Safety Certificate <span class="required-mark">*</span>
                    </label>
                    <div class="file-input-wrapper">
                        <input
                            type="file"
                            id="food_safety_certificate"
                            name="food_safety_certificate"
                            accept=".pdf,.jpg,.jpeg,.png"
                            required
                        >
                        <div class="file-info">Accepted formats: PDF, JPG, PNG (Max: 5MB)</div>
                    </div>
                    @error('food_safety_certificate')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Halal Certification Checkbox -->
                <div class="checkbox-group">
                    <input
                        type="checkbox"
                        id="has_halal"
                        name="has_halal"
                        value="1"
                        onchange="toggleHalalUpload(this)"
                    >
                    <label for="has_halal">My products are Halal certified</label>
                </div>

                <!-- Halal Certificate Upload (Hidden by default) -->
                <div class="form-group" id="halal-upload-section" style="display: none;">
                    <label for="halal_certificate">
                        Halal Certificate <span class="required-mark">*</span>
                    </label>
                    <div class="file-input-wrapper">
                        <input
                            type="file"
                            id="halal_certificate"
                            name="halal_certificate"
                            accept=".pdf,.jpg,.jpeg,.png"
                        >
                        <div class="file-info">Upload your halal certificate. Accepted formats: PDF, JPG, PNG (Max: 5MB)</div>
                    </div>
                    @error('halal_certificate')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="other_certificates">
                        Other Certificates (Optional)
                    </label>
                    <div class="file-input-wrapper">
                        <input
                            type="file"
                            id="other_certificates"
                            name="other_certificates"
                            accept=".pdf,.jpg,.jpeg,.png"
                        >
                        <div class="file-info">Any other relevant business certificates. Accepted formats: PDF, JPG, PNG (Max: 5MB)</div>
                    </div>
                    @error('other_certificates')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="submit-btn">Submit for Verification</button>
            </form>

            <div class="skip-link">
                <a href="{{ route('login') }}">Go back to login page</a>
            </div>
        </div>

        <div class="right-section"></div>
    </div>

    <script>
        function toggleHalalUpload(checkbox) {
            const halalSection = document.getElementById('halal-upload-section');
            const halalInput = document.getElementById('halal_certificate');

            if (checkbox.checked) {
                halalSection.style.display = 'block';
                halalInput.required = true;
            } else {
                halalSection.style.display = 'none';
                halalInput.required = false;
                halalInput.value = '';
            }
        }
    </script>
</body>
</html>
