<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Visitor Log System</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

</head>
<style>
    .brand-title {
        font-size: 20px;
        font-weight: bold;
        background: linear-gradient(45deg, #ff4d4d, #4d79ff, #00c6ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .system-title {
        font-size: 18px;
        font-weight: 600;
        background: linear-gradient(45deg, #4d79ff, #00c6ff, #ff4d4d);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .brand-logo {
        font-size: 28px;
        font-weight: bold;
        letter-spacing: 2px;
        background: linear-gradient(45deg, #381fee, #a2b0db, #00c6ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: inline-block;
    }
</style>

<body class="hold-transition sidebar-mini layout-fixed">

    <div class="wrapper">

        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                        <i class="fas fa-bars"></i>
                    </a>
                </li>
                <li class="nav-item d-flex align-items-center ml-2">
                    <span class="system-title">School Visitor Log Information System</span>
                </li>
            </ul>

            <ul class="navbar-nav ml-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                        data-toggle="dropdown">
                        <i class="fas fa-user rounded-circle" style="width:30px; height:30px; object-fit:cover;"></i>
                        <small class="text-muted">{{ ucfirst(auth()->user()->role) }}</small>

                        <span class="ml-1 text-primary">{{ auth()->user()->name }}</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="{{ route('profile') }}">
                            <i class="fas fa-user-edit mr-2"></i> Edit Profile
                        </a>
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item text-danger">
                                <i class="fas fa-sign-out-alt mr-2"></i> Logout
                            </button>
                        </form>
                    </div>
                </li>
            </ul>
        </nav>

        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <a href="/dashboard" class="brand-link text-center">
                <img src="{{ auth()->user()->profile_photo_url ?? '../img/profile.jpg' }}" class="rounded-circle mr-2"
                    style="width:35px;height:35px;object-fit:cover;">
                <span class="brand-logo">LOREJO</span>
            </a>

            <div class="sidebar">

                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column">
                        <li class="nav-item">
                            <a href="/dashboard" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        @if (auth()->user()->role === 'admin')
                            <li class="nav-item">
                                <a href="{{ route('users.index') }}"
                                    class="nav-link {{ request()->is('users*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-users"></i>
                                    <p>Users</p>
                                </a>
                            </li>
                        @endif

                        <li class="nav-item">
                            <a href="/visitors" class="nav-link {{ request()->is('visitors*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-users"></i>
                                <p>Visitors</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="/visits" class="nav-link {{ request()->is('visits*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-clipboard-list"></i>
                                <p>Visits</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('about.index') }}"
                                class="nav-link {{ request()->is('documentation') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-chart-line"></i>
                                <p>Documentation</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <div class="content-wrapper p-3">
            @yield('content')
        </div>

        <footer class="main-footer text-center">
            <strong>Visitor Log System</strong> |
            <a href="#">About</a> |
            <a href="{{ route('about.index') }}">Documentation</a>
        </footer>

    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>

</html>
