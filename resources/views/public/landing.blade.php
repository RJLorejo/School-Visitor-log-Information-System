<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VisitorLog</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            color: white;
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
            z-index: -3;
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

        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .navbar {
            backdrop-filter: blur(10px);
            background: rgba(0, 0, 0, 0.3);
        }

        section {
            min-height: 60vh;
            padding: 80px 20px;
            display: flex;
            align-items: center;
        }

        body {
            scroll-snap-type: y mandatory;
        }

        section {
            scroll-snap-align: start;
        }

        .hero {
            text-align: center;
        }

        .hero h1 {
            font-size: 2.5rem;
            font-weight: bold;
        }

        .cta-btn {
            border-radius: 50px;
            padding: 12px 30px;
        }

        .feature-card {
            padding: 20px;
            text-align: center;
            transition: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-10px) scale(1.03);
        }

        .fade-up {
            opacity: 0;
            transform: translateY(40px);
            transition: 0.8s;
        }

        .fade-up.show {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 1.8rem;
            }

            .cta-btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top px-4">
        <div class="img" style="        text-align: center; margin: 5px 10px;">
            <img src="{{ asset('img/logo.jpg') }}" alt="Logo"
                style="width: 40px; height: 40px; border-radius: 50%; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);">
        </div>
        <span class="navbar-brand">VisitorLog</span>

        <button class="navbar-toggler" data-toggle="collapse" data-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ml-auto text-center">
                <li class="nav-item">
                    <a href="#home" class="nav-link">Home</a>
                </li>
                <li class="nav-item">
                    <a href="#features" class="nav-link">Features</a>
                </li>
                <li class="nav-item">
                    <a href="#about" class="nav-link">About</a>
                </li>
                <li class="nav-item">
                    <a href="/login" class="btn btn-outline-light ml-2">Login</a>
                </li>
            </ul>
        </div>
    </nav>

    <section class="hero" id="home">
        <div class="container fade-up">
            <div class="glass mt-5 p-4">
                <h1>School Visitor Log Information System</h1>
                <p class="mt-3">Modern visitor management with QR & analytics</p>
                <a href="/visitor-form" class="btn btn-primary cta-btn mt-3">Get Started</a>
            </div>
            <div class="container text-center fade-up mt-5">
                <div class="glass p-3">
                    <div class="row">

                        <div class="col-12 col-md-4 mb-3">
                            <h2 id="today">0</h2>
                            <p>Visitors Today</p>
                        </div>

                        <div class="col-12 col-md-4 mb-3">
                            <h2 id="total">0</h2>
                            <p>Total Records</p>
                        </div>

                        <div class="col-12 col-md-4 mb-3">
                            <h2 id="active">0</h2>
                            <p>Currently Inside</p>
                        </div>

                    </div>

                    <p class="mt-2">Trusted and efficient system</p>
                </div>
            </div>
    </section>

    <section id="features">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3 fade-up">
                    <div class="glass feature-card">
                        <i class="fas fa-user-check fa-2x mb-2"></i>
                        <h5>Fast Registration</h5>
                        <p>Register visitors instantly</p>
                    </div>
                </div>

                <div class="col-md-4 mb-3 fade-up">
                    <div class="glass feature-card">
                        <i class="fas fa-qrcode fa-2x mb-2"></i>
                        <h5>QR Pass</h5>
                        <p>Secure digital gate pass</p>
                    </div>
                </div>

                <div class="col-md-4 mb-3 fade-up">
                    <div class="glass feature-card">
                        <i class="fas fa-chart-line fa-2x mb-2"></i>
                        <h5>Analytics</h5>
                        <p>Real-time visitor insights</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section id="about">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-md-6 fade-up">
                    <img src="{{ asset('img/sunn.jpg') }}" class="img-fluid rounded" style="width: 400px">
                </div>

                <div class="col-md-6 fade-up">
                    <div class="glass p-4">
                        <p>
                            The School Visitor Log Information System is a web-based platform designed to modernize
                            and automate visitor management in schools. It replaces traditional logbooks with a
                            secure, efficient, and real-time tracking system.
                        </p>

                        <p>
                            Visitors can pre-register online or at the gate’s computer, receive QR codes or passcodes,
                            and administrators can monitor activities through an analytics dashboard in real time.
                        </p>

                        <p>
                            This system provides a secure, efficient, and modern solution for managing school visitors.
                            It enhances security, reduces manual workload, and improves user experience through
                            automation
                            and real-time monitoring.
                        </p>

                    </div>
                </div>

            </div>
        </div>
    </section>



    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const elements = document.querySelectorAll('.fade-up');

        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('show');
                }
            });
        });

        elements.forEach(el => observer.observe(el));
    </script>
    <script>
        function loadStats() {
            fetch('/stats')
                .then(res => res.json())
                .then(data => {
                    document.getElementById('today').innerText = data.today;
                    document.getElementById('total').innerText = data.total;
                    document.getElementById('active').innerText = data.active;
                });
        }

        loadStats();

        setInterval(loadStats, 5000);
    </script>

</body>

</html>
