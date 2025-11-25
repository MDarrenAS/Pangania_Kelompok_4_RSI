<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email - {{ config('app.name') }}</title>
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

        .message {
            font-size: 15px;
            color: #333;
            margin-bottom: 24px;
            line-height: 1.6;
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
            margin-bottom: 16px;
        }

        .submit-btn:hover {
            background: #066666;
        }

        .logout-btn {
            width: 100%;
            max-width: 469px;
            padding: 11.61px;
            background: transparent;
            color: #666;
            font-size: 13px;
            font-weight: 500;
            border: none;
            cursor: pointer;
            transition: color 0.3s;
        }

        .logout-btn:hover {
            color: #333;
        }

        .success-message {
            color: #4CAF50;
            font-size: 14px;
            margin-bottom: 24px;
            padding: 12px 16px;
            background: #E8F5E9;
            border-radius: 8px;
            line-height: 1.6;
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
            <h1>Verify your email</h1>
            <p class="subtitle">We've sent you a verification link</p>

            <p class="message">
                Please verify your email address by clicking on the link we just emailed to you.
            </p>

            @if (session('status') == 'verification-link-sent')
                <div class="success-message">
                    A new verification link has been sent to the email address you provided during registration.
                </div>
            @endif

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="submit-btn">Resend verification email</button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">Log out</button>
            </form>
        </div>

        <div class="right-section"></div>
    </div>
</body>
</html>
