<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>VisitorLog | Login</title>

    <link href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        .login-page {
            background: linear-gradient(-45deg, #4facfe, #00f2fe, #667eea, #764ba2);
            background-size: 400% 400%;
            animation: gradientBG 12s ease infinite;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        @keyframes gradientBG {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .login-box {
            width: 100%;
            max-width: 380px;
        }

        .img {
            text-align: center;
            margin-bottom: 10px;
        }

        .img img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .login-logo {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .card {
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(18px);
            padding: 20px;
            position: relative;
            transition: 0.3s ease;
        }

        .card:hover {
            transform: translateY(-3px);
        }

        .close-btn {
            position: absolute;
            right: 15px;
            top: 10px;
            font-size: 22px;
            color: #aaa;
        }

        .close-btn:hover {
            color: #333;
        }

        .form-control {
            height: 48px;
            border-radius: 12px;
            transition: 0.3s;
        }

        .form-control:focus {
            border-color: #4facfe;
            box-shadow: 0 0 0 0.15rem rgba(79, 172, 254, 0.25);
        }

        .input-group-text {
            border-radius: 0 12px 12px 0;
            background: #f8f9fa;
        }

        .btn-primary {
            border-radius: 30px;
            padding: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            background: linear-gradient(45deg, #4facfe, #00f2fe);
            border: none;
            transition: 0.3s;
        }

        .btn-primary:hover {
            transform: scale(1.02);
            box-shadow: 0 6px 18px rgba(79, 172, 254, 0.4);
        }

        .text-sm {
            font-size: 13px;
        }

        .alert-danger {
            animation: shake 0.3s;
            border-radius: 10px;
        }

        @keyframes shake {
            0% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-5px);
            }

            50% {
                transform: translateX(5px);
            }

            75% {
                transform: translateX(-5px);
            }

            100% {
                transform: translateX(0);
            }
        }

        @media (max-width: 576px) {
            .login-logo {
                font-size: 20px;
            }

            .card {
                padding: 15px;
            }
        }
    </style>
</head>
<body>

<a href="{{ route('landing') }}" class="btn btn-light btn-modern ms-0% w-10">
    <i class="fas fa-home"></i> Home
</a>

    <div class="hold-transition login-page">

        <div class="login-box">
            <div class="img">
                <img src="{{ asset('img/logo.jpg') }}" alt="Logo">
            </div>
            <div class="login-logo text-white text-center">
                <b>School</b> Visitor Log Information System
            </div>

            <div class="card shadow-lg">
                <div class="card-body">

                    <a href="{{ route('landing') }}" class="close-btn">&times;</a>

                    <p class="login-box-msg text-muted">
                        Sign in to manage visitor records
                    </p>

                    @if (session('error'))
                        <div class="alert alert-danger py-2">
                            <small><i class="fas fa-exclamation-triangle mr-2"></i> {{ session('error') }}</small>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="input-group mb-3">
                            <input type="email" name="email" value="{{ old('email') }}"  class="form-control" placeholder="Email" required>
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-envelope text-muted"></span>
                                </div>
                            </div>
                        </div>
 
                        <div class="input-group mb-3">
                            <input type="password" id="password" name="password" class="form-control"
                                placeholder="Password" required>
                            <div class="input-group-append" onclick="togglePassword()" style="cursor:pointer;">
                                <div class="input-group-text">
                                    <span id="eye-icon" class="fas fa-eye text-muted"></span>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block elevation-2">
                            LOGIN
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordField = document.getElementById("password");
            const eyeIcon = document.getElementById("eye-icon");

            if (passwordField.type === "password") {
                passwordField.type = "text";
                eyeIcon.classList.replace("fa-eye", "fa-eye-slash");
            } else {
                passwordField.type = "password";
                eyeIcon.classList.replace("fa-eye-slash", "fa-eye");
            }
        }
        document.querySelector("form").addEventListener("submit", function() {
            const btn = document.querySelector("button");
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading Please wait...';
        });
    </script>

</body>

</html>
