<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two-Factor Authentication - {{ config('app.name') }}</title>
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

        input[type="text"] {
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
            text-align: center;
            letter-spacing: 0.5em;
        }

        input[type="text"]:focus {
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
            margin-bottom: 16px;
        }

        .submit-btn:hover {
            background: #066666;
        }

        .toggle-btn {
            background: none;
            border: none;
            color: #DEAE0F;
            font-size: 13px;
            font-weight: 500;
            text-decoration: underline;
            cursor: pointer;
            margin-top: 16px;
        }

        .toggle-btn:hover {
            color: #c99c0d;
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
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="left-section">
            <div x-data="{ showRecoveryInput: {{ $errors->has('recovery_code') ? 'true' : 'false' }} }">
                <div x-show="!showRecoveryInput">
                    <h1>Authentication Code</h1>
                    <p class="subtitle">Enter the authentication code provided by your authenticator application.</p>
                </div>

                <div x-show="showRecoveryInput" style="display: none;">
                    <h1>Recovery Code</h1>
                    <p class="subtitle">Please confirm access to your account by entering one of your emergency recovery codes.</p>
                </div>

                <form method="POST" action="{{ route('two-factor.login.store') }}">
                    @csrf

                    <div x-show="!showRecoveryInput">
                        <div class="form-group">
                            <label for="code">Code</label>
                            <input
                                type="text"
                                id="code"
                                name="code"
                                placeholder="000000"
                                maxlength="6"
                                required
                                autofocus
                                autocomplete="one-time-code"
                            >
                            @error('code')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div x-show="showRecoveryInput" style="display: none;">
                        <div class="form-group">
                            <label for="recovery_code">Recovery Code</label>
                            <input
                                type="text"
                                id="recovery_code"
                                name="recovery_code"
                                placeholder="Enter recovery code"
                                autocomplete="one-time-code"
                            >
                            @error('recovery_code')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="submit-btn">Verify</button>

                    <button
                        type="button"
                        class="toggle-btn"
                        @click="showRecoveryInput = !showRecoveryInput"
                        x-text="showRecoveryInput ? 'Use authentication code' : 'Use recovery code'"
                    >
                        Use recovery code
                    </button>
                </form>
            </div>
        </div>

        <div class="right-section"></div>
    </div>

    <script src="//unpkg.com/alpinejs" defer></script>
</body>
</html>

                    <div x-show="showRecoveryInput">
                        <div class="my-5">
                            <flux:input
                                type="text"
                                name="recovery_code"
                                x-ref="recovery_code"
                                x-bind:required="showRecoveryInput"
                                autocomplete="one-time-code"
                                x-model="recovery_code"
                            />
                        </div>

                        @error('recovery_code')
                            <flux:text color="red">
                                {{ $message }}
                            </flux:text>
                        @enderror
                    </div>

                    <flux:button
                        variant="primary"
                        type="submit"
                        class="w-full"
                    >
                        {{ __('Continue') }}
                    </flux:button>
                </div>

                <div class="mt-5 space-x-0.5 text-sm leading-5 text-center">
                    <span class="opacity-50">{{ __('or you can') }}</span>
                    <div class="inline font-medium underline cursor-pointer opacity-80">
                        <span x-show="!showRecoveryInput" @click="toggleInput()">{{ __('login using a recovery code') }}</span>
                        <span x-show="showRecoveryInput" @click="toggleInput()">{{ __('login using an authentication code') }}</span>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-layouts.auth>
