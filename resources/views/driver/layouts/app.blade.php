<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'لوحة المندوب') - مطعمي</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            background: #f0f2f5;
        }

        .sidebar {
            position: fixed;
            top: 0;
            right: 0;
            width: 260px;
            height: 100%;
            background: linear-gradient(135deg, #1a252f, #2c3e50);
            color: white;
        }

        .sidebar-header {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-header h3 {
            color: #e67e22;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 25px;
            color: white;
            text-decoration: none;
            transition: 0.3s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: #e67e22;
            padding-right: 35px;
        }

        .main-content {
            margin-right: 260px;
            padding: 20px;
        }

        .navbar-top {
            background: white;
            padding: 15px 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
        }

        .availability-badge {
            padding: 8px 15px;
            border-radius: 25px;
            font-weight: bold;
        }

        .available {
            background: #28a745;
            color: white;
        }

        .unavailable {
            background: #dc3545;
            color: white;
        }

        @media (max-width: 768px) {
            .sidebar {
                right: -260px;
            }

            .main-content {
                margin-right: 0;
            }
        }
    </style>
    @stack('styles')
</head>

<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <h3><i class="fas fa-motorcycle"></i> مندوب</h3>
            <small>{{ Auth::user()->name }}</small>
        </div>
        <div class="sidebar-menu">
            <a href="{{ route('driver.dashboard') }}"
                class="{{ request()->routeIs('driver.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> الرئيسية
            </a>
            <a href="{{ route('driver.dashboard') }}#my-orders">
                <i class="fas fa-truck"></i> طلباتي
            </a>
            <a href="{{ route('driver.dashboard') }}#available">
                <i class="fas fa-clipboard-list"></i> طلبات متاحة
            </a>
            <hr style="margin: 20px; border-color: rgba(255,255,255,0.1);">
            <a href="{{ url('/') }}"><i class="fas fa-store"></i> المتجر</a>
            <a href="{{ route('logout') }}"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i> خروج
            </a>
            <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none;">@csrf</form>
        </div>
    </div>

    <div class="main-content">
        <div class="navbar-top">
            <div><i class="fas fa-bars" id="menu-toggle" style="cursor: pointer;"></i></div>
            <div>
                <span class="availability-badge {{ Auth::user()->is_available ? 'available' : 'unavailable' }}">
                    {{ Auth::user()->is_available ? '🟢 متفرغ' : '🔴 غير متفرغ' }}
                </span>
                <span class="ms-3"><i class="fas fa-user-circle"></i> {{ Auth::user()->name }}</span>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">✅ {{ session('success') }} <button
                    type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">❌ {{ session('error') }} <button type="button"
                    class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif

        @yield('content')
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $('#menu-toggle').click(function() {
            $('.sidebar').toggleClass('active');
        });
        setTimeout(() => $('.alert').fadeOut(500), 3000);
    </script>
    @stack('scripts')
</body>

</html>
