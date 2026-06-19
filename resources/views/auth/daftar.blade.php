<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Kusuma Kost</title>

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">

    <style>
        body {
            background: #1f1f1f;
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
        }

        .daftar-wrapper {
            width: 100%;
            min-height: 100vh;
            background: #eaf0c9;

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 40px;
            box-sizing: border-box;
        }

        .daftar-container {
            background: #a8d394;
            width: 100%;
            max-width: 600px;

            padding: 60px 80px;
            border-radius: 20px;

            display: flex;
            justify-content: center;
            align-items: center;
        }

        .daftar-card {
            width: 100%;
            max-width: 300px;
            text-align: center;
            position: relative;
        }

        .daftar-title {
            font-size: 70px;
            font-weight: bold;
            margin-bottom: 50px;
            color: black;
            text-align: right;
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

        .login-link {
            text-align: right;
            font-weight: bold;
            color: #4b6f38;
            margin-bottom: 20px;
        }

        .login-link a {
            color: #4b6f38;
            text-decoration: underline;
        }

        .btn-daftar {
            width: 180px;

            border: 3px solid #7ba164;

            border-radius: 12px;

            background: #fefff0;

            color: #4b6f38;

            font-weight: bold;

            padding: 10px;
            cursor: pointer;
        }

        .btn-daftar:hover {
            background: #f0f5e0;
        }
    </style>

</head>

<body>

    <div class="daftar-wrapper">

        <div class="daftar-container">

            <div class="daftar-card">

                <div class="daftar-title">
                    DAFTAR
                </div>

                @if($errors->any())
                <div style="color:red; margin-bottom:15px; font-size:14px;">
                    @foreach($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
                @endif

                @if(session('success'))
                <div style="color:green; margin-bottom:15px; font-size:14px;">
                    {{ session('success') }}
                </div>
                @endif

                <form action="/daftar" method="POST">
                    @csrf

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        placeholder="Nama Lengkap"
                        value="{{ old('name') }}"
                        required>

                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        placeholder="Username"
                        value="{{ old('username') }}"
                        required>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Email"
                        value="{{ old('email') }}"
                        required>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Password"
                        required>

                    <input
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Konfirmasi Password"
                        required>

                    <div class="login-link">
                        <a href="/login">Already have account? Sign In</a>
                    </div>

                    <button type="submit" class="btn-daftar">
                        DAFTAR
                    </button>

                </form>

            </div>

        </div>

    </div>

</body>

</html>
