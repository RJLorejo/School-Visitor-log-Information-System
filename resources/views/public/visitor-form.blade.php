@extends('layouts.public')

@section('title', 'Visitor Check-In')

@section('content')

    <style>
        html,
        body {
            min-height: 100%;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            width: 100%;
            height: 100%;
            background: linear-gradient(-45deg, #4facfe, #00f2fe, #667eea, #764ba2);
            background-size: 400% 400%;
            animation: gradientBG 12s ease infinite;
            z-index: -2;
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

        .particle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.15);
            animation: float 10s linear infinite;
            z-index: -1;
        }

        @keyframes float {
            0% {
                transform: translateY(0);
                opacity: 0.5;
            }

            50% {
                transform: translateY(-50px);
                opacity: 0.3;
            }

            100% {
                transform: translateY(0);
                opacity: 0.5;
            }
        }

        .split-container {
            display: flex;
            min-height: 100vh;
        }

        .left-side {
            width: 50%;
            padding: 60px 40px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .left-content h2 {
            font-size: 28px;
        }

        .left-about {
            font-size: 16px;
            margin: 15px 0 25px;
        }

        .features {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 15px;
            text-align: center;
            transition: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px) scale(1.02);
        }

        .right-side {
            width: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        .glass-card {
            width: 100%;
            max-width: 480px;
            padding: 30px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(15px);
        }

        .form-control {
            height: 45px;
            font-size: 14px;
            border-radius: 10px;
        }

        .btn-modern {
            border-radius: 30px;
            padding: 10px 20px;
        }

        .form-control:focus {
            border-color: #4facfe;
            box-shadow: 0 0 0 0.1rem rgba(79, 172, 254, 0.3);
        }

        @media (max-width: 992px) {

            .split-container {
                flex-direction: column;
            }

            .left-side {
                width: 100%;
                text-align: center;
                padding: 40px 20px;
                align-items: center;
            }

            .features {
                flex-direction: row;
                flex-wrap: wrap;
                justify-content: center;
            }

            .feature-card {
                width: 30%;
                min-width: 100px;
            }

            .right-side {
                width: 100%;
                padding: 20px;
            }

            .glass-card {
                padding: 20px;
            }

            .btn-modern {
                width: 100%;
                margin-top: 10px;
            }

            .d-flex {
                flex-direction: column;
            }
        }

        @media (max-width: 576px) {

            .left-content h2 {
                font-size: 22px;
            }

            .left-about {
                font-size: 14px;
            }

            .feature-card {
                width: 100%;
            }

            .glass-card h3 {
                font-size: 18px;
            }
        }
    </style>
    <a href="{{ route('landing') }}" class="btn btn-light btn-modern ms-0%">
        <i class="fas fa-home"></i> Home</a>

    <div class="split-container">

        <div class="left-side">
            <div class="d-flex">
            </div>
            <div class="left-content">
                <h2>Visitor Log Information System</h2>
                <p class="left-about">
                    Manage visitors easily with QR passes, real-time logs, and smart analytics.
                </p>

                <div class="features">
                    <div class="feature-card">
                        <i class="fas fa-user-check fa-2x mb-2"></i>
                        <p>Fast Registration</p>
                    </div>

                    <div class="feature-card">
                        <i class="fas fa-qrcode fa-2x mb-2"></i>
                        <p>QR Gate Pass</p>
                    </div>

                    <div class="feature-card">
                        <i class="fas fa-chart-line fa-2x mb-2"></i>
                        <p>Analytics</p>
                    </div>
                </div>
            </div>

            @for ($i = 0; $i < 12; $i++)
                <div class="particle"
                    style="width:{{ rand(10, 30) }}px;
                       height:{{ rand(10, 30) }}px;
                       top:{{ rand(0, 90) }}%;
                       left:{{ rand(0, 90) }}%;
                       animation-delay: {{ rand(0, 10) }}s;">
                </div>
            @endfor
        </div>

        <div class="right-side">
            <div class="glass-card shadow-lg">

                <h3 class="text-center mb-3">Register Your Visit</h3>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-warning">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('visitor.store') }}">
                    @csrf

                    <h6 class="mt-2">Visitor Info</h6>

                    <input type="text" name="full_name" class="form-control mb-2" placeholder="Full Name"
                        value="{{ old('full_name') }}" required>

                    <input type="text" name="contact_number" class="form-control mb-2" maxlength="11"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="Contact Number"
                        value="{{ old('contact_number') }}" required>

                    <input type="email" name="email" class="form-control mb-2" placeholder="Email (optional)"
                        value="{{ old('email') }}">

                    <input type="text" name="address" class="form-control mb-3" placeholder="Address"
                        value="{{ old('address') }}" required>

                    <h6>Visit Info</h6>

                    <input type="text" name="purpose" class="form-control mb-2" placeholder="Purpose of Visit"
                        value="{{ old('purpose') }}" required>

                    <input type="text" name="person_to_visit" class="form-control mb-2" placeholder="Person to Visit"
                        value="{{ old('person_to_visit') }}" required>

                    <select name="department" class="form-control mb-3" required>
                        <option value="">Select Department</option>
                        <option value="Registrar">Registrar</option>
                        <option value="Dean">Dean</option>
                        <option value="IT">IT</option>
                        <option value="Sas">Sas</option>
                        <option value="icte_Office">Cicte Office</option>
                        <option value="Library">Library</option>
                    </select>

                    <div class="d-flex justify-content-between mt-3 flex-wrap">
                        <a href="{{ route('landing') }}" class="btn btn-light btn-modern">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-success btn-modern">
                            Register Visit
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
    <script>
        document.querySelector("form").addEventListener("submit", function() {
            document.querySelector("button").innerText = "Loading Please wait...";
        });
    </script>

@endsection
