<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Mommae Gym') }} - Login</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700&display=swap" rel="stylesheet" />

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(180deg, rgb(46, 32, 168) 52%, #1286FF 100%);
            min-height: 100vh;
            display: flex;
            overflow: hidden;
        }

        /* LEFT SIDE - LOGO BESAR DI TENGAH */
        .left-side {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        .logo-large {
            width: 300px;
            height: 300px;
            background: linear-gradient(180deg, rgb(46, 32, 168) 52%, #1286FF 100%);
            border-radius: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            margin-bottom: 30px;
        }

        .logo-large img {
            width: 200px;
            height: 200px;
            object-fit: contain;
        }

        .brand-large {
            color: white;
            font-size: 48px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .brand-large span {
            font-weight: 300;
        }

        /* RIGHT SIDE - FORM LOGIN DI TENGAH */
        .right-side {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        .login-card {
            background: white;
            border-radius: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            width: 450px;
            padding: 50px 40px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header h2 {
            color: #333;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .login-header p {
            color: #666;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 25px;
            text-align: left;
        }

        label {
            display: block;
            color: #333;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #E0E0E0;
            border-radius: 15px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
            outline: none;
        }

        input:focus {
            border-color: #6C5CE7;
            box-shadow: 0 0 0 3px rgba(108, 92, 231, 0.1);
        }

        .btn-signin {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #0836b4 0%, #1286FF 100%);
            color: white;
            border: none;
            border-radius: 15px;
            font-size: 16px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            box-shadow: 0 10px 20px rgba(108, 92, 231, 0.3);
        }

        .btn-signin:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px rgba(108, 92, 231, 0.4);
        }

        .create-account {
            text-align: center;
            margin-top: 30px;
            color: #666;
            font-size: 14px;
        }

        .create-account a {
            color: #6C5CE7;
            font-weight: 600;
            text-decoration: none;
        }

        .error-message {
            color: #E74C3C;
            font-size: 12px;
            margin-top: 5px;
        }

        /* Responsive untuk layar kecil */
        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }
            .left-side {
                min-height: 400px;
            }
            .logo-large {
                width: 200px;
                height: 200px;
                border-radius: 50px;
            }
            .logo-large img {
                width: 120px;
                height: 120px;
            }
            .brand-large {
                font-size: 36px;
            }
        }
    </style>
</head>
<body>
    <!-- LEFT SIDE - LOGO BESAR DI TENGAH -->
    <div class="left-side">
        <div class="logo-large">
            <img src="{{ asset('images/logo.png') }}" alt="Mommae Gym Logo">
        </div>
        <div class="brand-large">MOMMAE<span>GYM</span></div>
    </div>

    <!-- RIGHT SIDE - FORM LOGIN DI TENGAH -->
    <div class="right-side">
        <div class="login-card">
            <div class="login-header">
                <h2>Selamat Datang!</h2>
                <p>Log in untuk mengakses akun</p>
            </div>

            @if (session('status'))
                <div style="background: #D4EDDA; color: #155724; padding: 10px; border-radius: 10px; margin-bottom: 20px;">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="Masukkan username anda" required autofocus>
                    @error('username')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password anda" required>
                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display: flex; align-items: center; margin-bottom: 20px;">
                    <input type="checkbox" id="remember" name="remember" style="width: auto; margin-right: 10px;">
                    <label for="remember" style="display: inline; margin-bottom: 0;">Ingat saya?</label>
                </div>

                <button type="submit" class="btn-signin">Log-in</button>
            </form>

            <div class="create-account">
                Belum punya akun? <a href="{{ route('register') }}">Buat Akun</a>
            </div>
        </div>
    </div>
</body>
</html>