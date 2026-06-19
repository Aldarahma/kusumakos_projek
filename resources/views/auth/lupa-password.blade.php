<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lupa Password - Kusuma Kost</title>

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">

    <style>
        body {
            background: #1f1f1f;
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
        }

        .lupa-wrapper {
            width: 100%;
            min-height: 100vh;
            background: #eaf0c9;

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 40px;
            box-sizing: border-box;
        }

        .lupa-container {
            background: #a8d394;
            width: 100%;
            max-width: 600px;

            padding: 60px 80px;
            border-radius: 20px;

            display: flex;
            justify-content: center;
            align-items: center;
        }

        .lupa-card {
            width: 100%;
            max-width: 300px;
            text-align: center;
        }

        .lupa-title {
            font-size: 50px;
            font-weight: bold;
            margin-bottom: 10px;
            color: black;
            line-height: 1.2;
        }

        .lupa-subtitle {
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

        .btn-kirim {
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

        .btn-kirim:hover {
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

    <div class="lupa-wrapper">

        <div class="lupa-container">

            <div class="lupa-card">

                <div class="lupa-title">
                    LUPA<br>PASSWORD
                </div>

                <div class="lupa-subtitle">
                    Masukkan email Anda untuk menerima link reset password
                </div>

                @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
                @endif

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

                <form action="{{ route('password.email') }}" method="POST">
                    @csrf

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Email Anda"
                        value="{{ old('email') }}"
                        required
                        autofocus>

                    <button type="submit" class="btn-kirim">
                        KIRIM LINK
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
