<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'لوحة التحكم') - مطعمي</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Tajawal', 'Tahoma', sans-serif; background: #f0f2f5; }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            right: 0;
            width: 280px;
            height: 100%;
            background: linear-gradient(135deg, #1a252f, #2c3e50);
            color: white;
            transition: all 0.3s;
            z-index: 1000;
        }
        .sidebar-header {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-header h3 { color: #e67e22; margin: 0; }
        .sidebar-menu { padding: 20px 0; }
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 25px;
            color: white;
            text-decoration: none;
            transition: 0.3s;
        }
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: #e67e22;
            padding-right: 35px;
        }
        .sidebar-menu a i { width: 25px; }

        /* Main Content */
        .main-content {
            margin-right: 280px;
            padding: 20px;
        }

        /* Navbar */
        .navbar-top {
            background: white;
            padding: 15px 25px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Cards */
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            transition: 0.3s;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .stat-card i { font-size: 48px; color: #e67e22; margin-bottom: 15px; }
        .stat-card h3 { font-size: 32px; margin: 10px 0; }

        @media (max-width: 768px) {
            .sidebar { right: -280px; }
            .main-content { margin-right: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <h3><i class="fas fa-utensils"></i> مطعمي</h3>
        <small>لوحة التحكم</small>
    </div>
    <div class="sidebar-menu">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-tachometer-alt"></i> الرئيسية
        </a>
        <a href="{{ route('admin.orders') }}" class="{{ request()->routeIs('admin.orders*') ? 'active' : '' }}">
            <i class="fas fa-truck"></i> الطلبات
        </a>
        <a href="{{ route('admin.drivers') }}" class="{{ request()->routeIs('admin.drivers*') ? 'active' : '' }}">
            <i class="fas fa-motorcycle"></i> المناديب
        </a>
        <a href="{{ route('admin.menu') }}" class="{{ request()->routeIs('admin.menu*') ? 'active' : '' }}">
            <i class="fas fa-pizza-slice"></i> قائمة الطعام
        </a>
        <a href="{{ route('admin.customers') }}" class="{{ request()->routeIs('admin.customers*') ? 'active' : '' }}">
            <i class="fas fa-users"></i> العملاء
        </a>
        <a href="{{ route('admin.reports') }}" class="{{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
            <i class="fas fa-chart-line"></i> التقارير
        </a>
        <hr style="margin: 20px; border-color: rgba(255,255,255,0.1);">
        <a href="{{ url('/') }}">
            <i class="fas fa-store"></i> المتجر
        </a>
        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt"></i> خروج
        </a>
        <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none;">@csrf</form>
    </div>
</div>

<div class="main-content">
    <div class="navbar-top">
        <div>
            <i class="fas fa-bars" id="menu-toggle" style="cursor: pointer; font-size: 24px;"></i>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span><i class="fas fa-user-circle"></i> {{ Auth::user()->name }}</span>
            <span class="badge bg-warning">{{ Auth::user()->role }}</span>
        </div>
    </div>

    @yield('content')
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $('#menu-toggle').click(function() {
        $('.sidebar').toggleClass('active');
    });

    // رسائل التنبيه تختفي تلقائياً
    setTimeout(function() {
        $('.alert').fadeOut(500);
    }, 3000);
</script>
@stack('scripts')
</body>
</html>
