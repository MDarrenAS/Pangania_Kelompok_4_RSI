<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - {{ config('app.name') }}</title>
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
            background: url('{{ asset('images/Sign Up Module.png') }}') center/cover;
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

        .input-wrapper {
            position: relative;
        }

        input[type="email"],
        input[type="password"] {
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

        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: #078080;
        }

        input::placeholder {
            color: #D9D9D9;
        }

        .password-group {
            position: relative;
        }

        .forgot-password {
            position: absolute;
            right: 0;
            top: 0;
            font-size: 11.61px;
            font-weight: 500;
            color: #DEAE0F;
            text-decoration: underline;
            cursor: pointer;
        }

        .remember-checkbox {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 20px 0;
        }

        .remember-checkbox input[type="checkbox"] {
            width: 16px;
            height: 16px;
            cursor: pointer;
            accent-color: #078080;
        }

        .remember-checkbox label {
            font-size: 10.45px;
            margin-bottom: 0;
            cursor: pointer;
        }

        .signin-btn {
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

        .signin-btn:hover {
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

        .social-btn img {
            width: 24px;
            height: 24px;
        }

        .social-btn span {
            font-size: 13.93px;
            font-weight: 500;
            color: black;
        }

        .signup-link {
            font-size: 16.25px;
            font-weight: 500;
            margin-top: 20px;
        }

        .signup-link a {
            color: #DEAE0F;
            text-decoration: underline;
        }

        .error-message {
            color: #FF3A44;
            font-size: 11px;
            margin-top: 4px;
        }

        .success-message {
            color: #4CAF50;
            font-size: 12px;
            margin-bottom: 16px;
            padding: 8px 12px;
            background: #E8F5E9;
            border-radius: 8px;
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
    <div class="container">
        <div class="left-section">
            <h1>Welcome back!</h1>
            <p class="subtitle">Enter your Credentials to access your account</p>

            @if (session('status'))
                <div class="success-message">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="form-group">
                    <label for="email">Email address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                    >
                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group password-group">
                    <label for="password">Password</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-password">Forgot Password?</a>
                    @endif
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

                <div class="remember-checkbox">
                    <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label for="remember">Remember for 30 days</label>
                </div>

                <button type="submit" class="signin-btn">Sign In</button>
            </form>

            <div class="social-buttons">
                <button type="button" class="social-btn" onclick="alert('Google authentication would be implemented here')">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                    </svg>
                    <span>Sign in with Google</span>
                </button>

                <button type="button" class="social-btn" onclick="alert('Apple authentication would be implemented here')">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M17.05 20.28c-.98.95-2.05.8-3.08.35-1.09-.46-2.09-.48-3.24 0-1.44.62-2.2.44-3.06-.35C2.79 15.25 3.51 7.59 9.05 7.31c1.35.07 2.29.74 3.08.8 1.18-.24 2.31-.93 3.57-.84 1.51.12 2.65.72 3.4 1.8-3.12 1.87-2.38 5.98.48 7.13-.57 1.5-1.31 2.99-2.53 4.08l-.01-.01zM12.03 7.25c-.15-2.23 1.66-4.07 3.74-4.25.29 2.58-2.34 4.5-3.74 4.25z" fill="#000000"/>
                    </svg>
                    <span>Sign in with Apple</span>
                </button>
            </div>

            <p class="signup-link">
                Don't have an account? <a href="{{ route('register') }}">Sign Up</a>
            </p>
        </div>

        <div class="right-section"></div>
    </div>
</body>
</html>
