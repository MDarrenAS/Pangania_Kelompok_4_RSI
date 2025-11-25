<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful - Pangania</title>
    <link rel="icon" href="{{ asset('images/LOGO 4.png') }}" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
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
            align-items: center;
            text-align: center;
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

        .success-icon {
            width: 120px;
            height: 120px;
            background: #078080;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 32px;
        }

        .success-icon svg {
            width: 60px;
            height: 60px;
            color: white;
        }

        h1 {
            font-size: 42px;
            font-weight: 600;
            color: black;
            margin-bottom: 16px;
        }

        .subtitle {
            font-size: 18px;
            font-weight: 400;
            color: #555555;
            margin-bottom: 32px;
            max-width: 500px;
            line-height: 1.6;
        }

        .info-box {
            background: white;
            border: 2px solid #078080;
            border-radius: 16px;
            padding: 32px;
            max-width: 550px;
            margin-bottom: 32px;
        }

        .info-box h2 {
            font-size: 20px;
            font-weight: 600;
            color: #078080;
            margin-bottom: 16px;
        }

        .info-box p {
            font-size: 15px;
            color: #555555;
            line-height: 1.7;
            margin-bottom: 12px;
        }

        .info-box ul {
            list-style: none;
            padding-left: 0;
            margin-top: 16px;
        }

        .info-box li {
            font-size: 14px;
            color: #555555;
            padding: 8px 0;
            padding-left: 28px;
            position: relative;
        }

        .info-box li:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #078080;
            font-weight: bold;
            font-size: 16px;
        }

        .continue-btn {
            width: 100%;
            max-width: 350px;
            padding: 14px;
            background: #078080;
            color: white;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: background 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .continue-btn:hover {
            background: #066666;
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

            .info-box {
                padding: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="left-section">
            <div class="success-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <h1>Application Submitted!</h1>

            @if(auth()->user()->isSeller())
                <p class="subtitle">
                    Thank you for submitting your seller application. Our team will review your information and get back to you soon.
                </p>

                <div class="info-box">
                    <h2>What Happens Next?</h2>
                    <p>Our verification team is now reviewing your application to ensure quality and safety on the Pangania platform.</p>

                    <ul>
                        <li>Review process typically takes 1-2 business days</li>
                        <li>You will receive an email notification once your account is reviewed</li>
                        <li>If approved, you can start listing products immediately</li>
                        <li>If additional information is needed, we'll contact you</li>
                    </ul>
                </div>

                <p class="subtitle" style="font-size: 14px; color: #888;">
                    We will send updates to <strong>{{ auth()->user()->email }}</strong>
                </p>

                <a href="{{ route('home') }}" class="continue-btn">
                    Return to Homepage
                </a>
            @else
                <p class="subtitle">
                    Welcome to Pangania! Your buyer account has been successfully created.
                </p>

                <div class="info-box">
                    <h2>You're All Set!</h2>
                    <p>Your account is now active and ready to use. Start exploring fresh products from verified sellers.</p>

                    <ul>
                        <li>Browse thousands of quality products</li>
                        <li>Connect directly with verified sellers</li>
                        <li>Secure payment and delivery options</li>
                        <li>Track your orders in real-time</li>
                    </ul>
                </div>

                <a href="{{ route('home') }}" class="continue-btn">
                    Start Shopping
                </a>
            @endif
        </div>

        <div class="right-section"></div>
    </div>
</body>
</html>
