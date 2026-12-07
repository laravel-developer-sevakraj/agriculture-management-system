<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Agriculture | Admin Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #103d24, #267344, #8dbd69);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 950px;
            min-height: 550px;
            display: flex;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }

        /* LEFT SIDE */

        .login-left {
            width: 50%;
            background: linear-gradient(rgba(12, 53, 28, 0.75), rgba(12, 53, 28, 0.85)),
            url('{{ asset("img/services-img.png") }}');
            center/cover;
    
                 background-repeat: no-repeat;
                 background-size: cover;


            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 50px;
        }

        .login-left i {
            font-size: 65px;
            margin-bottom: 25px;
        }

        .login-left h1 {
            font-size: 34px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .login-left p {
            font-size: 15px;
            line-height: 1.8;
            color: #e1f1e4;
        }

        .left-footer {
            margin-top: 45px;
            font-size: 13px;
            color: #d5ead9;
        }

        /* RIGHT SIDE */

        .login-right {
            width: 50%;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo-icon {
            width: 65px;
            height: 65px;
            background: #e6f4e9;
            color: #218044;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin-bottom: 25px;
        }

        .login-right h2 {
            font-weight: 700;
            color: #193c26;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #858585;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
            color: #344b39;
            margin-bottom: 8px;
        }

        .input-group {
            border: 1px solid #dfe7df;
            border-radius: 9px;
            overflow: hidden;
        }

        .input-group-text {
            background: #f7faf7;
            border: none;
            color: #438653;
            padding: 12px 15px;
        }

        .form-control {
            border: none;
            padding: 12px;
            box-shadow: none !important;
            font-size: 14px;
        }

        .input-group:focus-within {
            border-color: #329453;
            box-shadow: 0 0 0 3px rgba(50,148,83,0.10);
        }

        .password-toggle {
            cursor: pointer;
        }

        .login-btn {
            width: 100%;
            padding: 13px;
            background: #218044;
            border: none;
            color: white;
            border-radius: 9px;
            font-weight: 600;
            font-size: 15px;
            margin-top: 15px;
            transition: 0.3s;
        }

        .login-btn:hover {
            background: #145d30;
            transform: translateY(-2px);
        }

        .secure-text {
            text-align: center;
            margin-top: 25px;
            font-size: 12px;
            color: #999;
        }

        .secure-text i {
            color: #218044;
            margin-right: 5px;
        }

        @media(max-width: 768px) {

            .login-wrapper {
                max-width: 450px;
                min-height: auto;
            }

            .login-left {
                display: none;
            }

            .login-right {
                width: 100%;
                padding: 40px 28px;
            }
        }

    </style>
</head>

<body>

    <div class="login-wrapper">

        <!-- LEFT SECTION -->

        <div class="login-left">

            <i class="bi bi-flower1"></i>

            <h1>Agriculture<br>Management</h1>

            <p>
                Welcome to your Agriculture Management System.
                Manage your website content, crops, services
                and customer enquiries from one place.
            </p>

            <div class="left-footer">
                <i class="bi bi-leaf"></i>
                Growing a Better Tomorrow
            </div>

        </div>


        <!-- RIGHT SECTION -->

        <div class="login-right">

            <div class="logo-icon">
                <i class="bi bi-person-lock"></i>
            </div>

            <h2>Admin Login</h2>

            <p class="subtitle">
                Welcome back! Please login to your account.
            </p>


            <!-- ERROR MESSAGE -->

            @if ($errors->any())

                <div class="alert alert-danger py-2">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    {{ $errors->first() }}
                </div>

            @endif


            <!-- LOGIN FORM -->

            <form action="{{ route('admin.login.submit') }}" method="POST">

                @csrf

                <!-- EMAIL -->

                <div class="mb-4">

                    <label class="form-label">Email Address</label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-envelope"></i>
                        </span>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Enter your email"
                            value="{{ old('email') }}"
                            required
                        >

                    </div>

                </div>


                <!-- PASSWORD -->

                <div class="mb-3">

                    <label class="form-label">Password</label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="Enter your password"
                            required
                        >

                        <span class="input-group-text password-toggle"
                              onclick="togglePassword()">

                            <i class="bi bi-eye" id="eyeIcon"></i>

                        </span>

                    </div>

                </div>


                <!-- LOGIN BUTTON -->

                <button type="submit" class="login-btn">

                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Login to Dashboard

                </button>

            </form>


            <div class="secure-text">

                <i class="bi bi-shield-check"></i>
                Secure Admin Access

            </div>

        </div>

    </div>


    <!-- SHOW / HIDE PASSWORD -->

    <script>

        function togglePassword() {

            const password = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (password.type === 'password') {

                password.type = 'text';

                eyeIcon.classList.remove('bi-eye');
                eyeIcon.classList.add('bi-eye-slash');

            } else {

                password.type = 'password';

                eyeIcon.classList.remove('bi-eye-slash');
                eyeIcon.classList.add('bi-eye');

            }

        }

    </script>

</body>
</html>
