<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reset Password - Kusuma Kost</title>

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">

    <style>
        body {
            background: #1f1f1f;
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
        }

        .reset-wrapper {
            width: 100%;
            min-height: 100vh;
            background: #eaf0c9;

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 40px;
            box-sizing: border-box;
        }

        .reset-container {
            background: #a8d394;
            width: 100%;
            max-width: 600px;

            padding: 60px 80px;
            border-radius: 20px;

            display: flex;
            justify-content: center;
            align-items: center;
        }

        .reset-card {
            width: 100%;
            max-width: 300px;
            text-align: center;
        }

        .reset-title {
            font-size: 45px;
            font-weight: bold;
            margin-bottom: 10px;
            color: black;
            line-height: 1.2;
        }

        .reset-subtitle {
            font-size: 14px;
            color: #4b6f38;
            margin-bottom: 30px;
            font-weight: 600;
        }

        .form-control {
            background: #5d8749 !important;
            border: none !important;
            height: 50px;
            border-radius: 12px !important;
            color: white !important;
            margin-bottom: 20px;
        }

        .form-control::placeholder {
            color: white !important;
            opacity: 1;
        }

        .btn-reset {
            width: 180px;
            border: 3px solid #7ba164;
            border-radius: 12px;
            background: #fefff0;
            color: #4b6f38;
            font-weight: bold;
            padding: 10px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-reset:hover {
            background: #f0f5e0;
        }

        .kembali-link {
            margin-top: 20px;
            font-weight: bold;
            color: #4b6f38;
        }

        .kembali-link a {
            color: #4b6f38;
            text-decoration: underline;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
        }
    </style>

</head>

<body>

    <div class="reset-wrapper">

        <div class="reset-container">

            <div class="reset-card">

                <div class="reset-title">
                    RESET<br>PASSWORD
                </div>

                <div class="reset-subtitle">
                    Masukkan email dan password baru Anda
                </div>

                @if(session('error'))
                <div class="alert-error">
                    {{ session('error') }}
                </div>
                @endif

                @if($errors->any())
                <div style="color:red; margin-bottom:15px; font-size:14px;">
                    @foreach($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
                @endif

                <form action="{{ route('password.update') }}" method="POST">
                    @csrf

                    <input type="hidden" name="token" value="{{ $token }}">

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Email Anda"
                        value="{{ old('email', $email ?? '') }}"
                        required
                        autofocus>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Password Baru (min. 6 karakter)"
                        required>

                    <input
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Konfirmasi Password Baru"
                        required>

                    <button type="submit" class="btn-reset">
                        RESET
                    </button>

                </form>

                <div class="kembali-link">
                    <a href="/login">Kembali ke Login</a>
                </div>

            </div>

        </div>

    </div>

</body>

</html>
