<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - {{ config('app.name') }}</title>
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
            margin-top: 8px;
        }

        .submit-btn:hover {
            background: #066666;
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
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="left-section">
            <h1>Reset password</h1>
            <p class="subtitle">Please enter your new password below</p>

            @if (session('status'))
                <div class="success-message">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ request()->route('token') }}">

                <div class="form-group">
                    <label for="email">Email address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        value="{{ request('email') }}"
                        required
                        autofocus
                    >
                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter new password"
                        required
                    >
                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm Password</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Confirm new password"
                        required
                    >
                    @error('password_confirmation')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="submit-btn">Reset password</button>
            </form>
        </div>

        <div class="right-section"></div>
    </div>
</body>
</html>
