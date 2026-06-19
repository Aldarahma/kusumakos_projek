<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Kusuma Kost</title>

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">

    <style>
        body {
            background: #1f1f1f;
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
        }

        .login-wrapper {
            width: 100%;
            min-height: 100vh;
            background: #eaf0c9;

            display: flex;
            justify-content: center;
            align-items: center;
            /* ubah ini */

            padding: 40px;
            box-sizing: border-box;
        }

        .login-container {

            background: #a8d394;
            width: 100%;
            max-width: 600px;

            padding: 60px 80px;
            border-radius: 20px;

            display: flex;
            justify-content: center;
            align-items: center;
            /* ubah ini */
        }

        .login-card {
            width: 100%;
            max-width: 300px;
            text-align: center;
        }

        .login-title {
            font-size: 70px;
            font-weight: bold;
            margin-bottom: 50px;
            color: black;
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

        .forgot {
            text-align: right;
            font-weight: bold;
            color: #4b6f38;
            margin-bottom: 20px;
        }

        .social-login {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;

            margin-bottom: 20px;
        }

        .social-circle {

            width: 70px;
            height: 70px;

            background: #4b6f38;

            border-radius: 50%;

            display: flex;
            justify-content: center;
            align-items: center;

            color: white;

            font-size: 35px;
            font-weight: bold;
        }

        .signup-text {
            color: #4b6f38;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .btn-login {

            width: 180px;

            border: 3px solid #7ba164;

            border-radius: 12px;

            background: #fefff0;

            color: #4b6f38;

            font-weight: bold;

            padding: 10px;
        }
    </style>

</head>

<body>

    <div class="login-wrapper">


        <div class="login-container">

            <div class="login-card">

                <div class="login-title">
                    LOGIN
                </div>

                @if(session('error'))
                <div style="color:red; margin-bottom:15px;">
                    {{ session('error') }}
                </div>
                @endif

                <form action="/login" method="POST" autocomplete="off">
                    @csrf

                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        placeholder="Username"
                        autocomplete="username">

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Password"
                        autocomplete="current-password">

                    <div class="forgot">
                        <a href="/lupa-password" style="color: #4b6f38; text-decoration: underline;">
                            Forgot password?
                        </a>
                    </div>

                    <div class="social-login">

                        <div class="social-circle">
                            G
                        </div>

                        <div style="font-weight:bold; color:white;">
                            Or
                        </div>

                        <div class="social-circle">
                            f
                        </div>

                    </div>

                    <div class="signup-text">
                        <a href="/daftar" style="color: #4b6f38; text-decoration: underline;">
                            Dont have account? Sign Up
                        </a>
                    </div>

                    <button type="submit" class="btn-login">
                        LOGIN
                    </button>

                </form>

            </div>

        </div>

    </div>

</body>

</html>