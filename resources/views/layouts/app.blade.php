<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="google-maps-api-key" content="{{ env('GOOGLE_MAPS_API_KEY') }}">
    <title>@yield('title', 'مطعمي') - نظام تتبع الطلبات</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Tajawal', 'Tahoma', Arial, sans-serif;
            background: linear-gradient(135deg, #f5f5f5 0%, #e8e8e8 100%);
            padding-top: 80px;
            min-height: 100vh;
        }

        /* ========== شريط التنقل ========== */
        .navbar {
            background: linear-gradient(135deg, #1a252f 0%, #2c3e50 100%);
            color: white;
            padding: 15px 30px;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #e67e22;
            text-decoration: none;
            transition: transform 0.3s;
        }

        .logo:hover {
            transform: scale(1.05);
            color: #f39c12;
        }

        .logo span {
            color: white;
        }

        .nav-links {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 8px 18px;
            border-radius: 25px;
            transition: all 0.3s;
            font-size: 16px;
            font-weight: 500;
        }

        .nav-links a:hover {
            background: #e67e22;
            color: white;
            transform: translateY(-2px);
        }

        .nav-links a.active {
            background: #e67e22;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
            background: rgba(255, 255, 255, 0.1);
            padding: 5px 20px;
            border-radius: 40px;
        }

        .user-name {
            color: #e67e22;
            font-weight: bold;
        }

        .logout-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 6px 18px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .logout-btn:hover {
            background: #c0392b;
            transform: scale(1.05);
        }

        /* المحتوى الرئيسي */
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 20px;
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* رسائل التنبيه */
        .alert {
            padding: 12px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            border: none;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                transform: translateX(-100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .alert-success {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
            border-right: 4px solid #28a745;
        }

        .alert-danger {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            color: #721c24;
            border-right: 4px solid #dc3545;
        }

        /* زر العودة */
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #7f8c8d;
            color: white;
            padding: 10px 25px;
            text-decoration: none;
            border-radius: 30px;
            margin-bottom: 20px;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }

        .back-btn:hover {
            background: #6c7a7a;
            transform: translateX(-5px);
        }

        /* تذييل الصفحة */
        .footer {
            text-align: center;
            padding: 30px;
            background: linear-gradient(135deg, #1a252f 0%, #2c3e50 100%);
            color: white;
            margin-top: 60px;
        }

        /* أزرار مخصصة */
        .btn-custom {
            background: linear-gradient(135deg, #e67e22, #f39c12);
            border: none;
            padding: 10px 25px;
            border-radius: 30px;
            color: white;
            font-weight: bold;
            transition: all 0.3s;
        }

        .btn-custom:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(230, 126, 34, 0.4);
        }

        /* كروت */
        .card-hover {
            transition: all 0.3s;
            border-radius: 15px;
            overflow: hidden;
        }

        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                justify-content: center;
            }

            body {
                padding-top: 130px;
            }
        }

        /* ألوان وأيقونات حسب الدور */
        .role-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-right: 8px;
        }

        .admin-badge {
            background: #e74c3c;
            color: white;
        }

        .driver-badge {
            background: #3498db;
            color: white;
        }

        .customer-badge {
            background: #2ecc71;
            color: white;
        }

        .admin-name {
            color: #e74c3c !important;
        }

        .driver-name {
            color: #3498db !important;
        }

        .customer-name {
            color: #2ecc71 !important;
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- شريط التنقل -->
    <!-- شريط التنقل -->
    <nav class="navbar">
        <a href="{{ url('/') }}" class="logo">🍕 مطعم<span>ي</span></a>
        <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}">
            <i class="fas fa-users-cog"></i> المستخدمين والصلاحيات
        </a>
        <div class="nav-links">
            <a href="{{ url('/') }}">🏠 الرئيسية</a>
            <a href="{{ url('/menu') }}">🍔 قائمة الطعام</a>

            @auth
                @if (Auth::user()->role == 'customer')
                    <a href="{{ url('/orders') }}">📦 طلباتي</a>
                    <a href="{{ url('/track-order') }}">📍 تتبع طلب</a>
                @endif

                @if (Auth::user()->role == 'admin')
                    <a href="{{ url('/admin') }}">👑 لوحة التحكم</a>
                @endif

                @if (Auth::user()->role == 'driver')
                    <a href="{{ url('/driver') }}">🏍️ لوحة المندوب</a>
                @endif

                <div class="user-info">
                    @if (Auth::user()->role == 'admin')
                        <span>👑</span>
                        <span class="user-name admin-name">{{ Auth::user()->name }}</span>
                        <span class="role-badge admin-badge">مدير النظام</span>
                    @elseif(Auth::user()->role == 'driver')
                        <span>🏍️</span>
                        <span class="user-name driver-name">{{ Auth::user()->name }}</span>
                        <span class="role-badge driver-badge">مندوب توصيل</span>
                    @else
                        <span>👤</span>
                        <span class="user-name customer-name">{{ Auth::user()->name }}</span>
                        <span class="role-badge customer-badge">عميل</span>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="logout-btn">🚪 خروج</button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}">🔐 دخول</a>
                <a href="{{ route('register') }}">📝 تسجيل</a>
            @endauth
        </div>
    </nav>

    <!-- المحتوى الرئيسي -->
    <main class="container">
        @if (session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <!-- تذييل الصفحة -->
    <!-- تذييل الصفحة -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><i class="fas fa-utensils"></i> مطعمي</h5>
                    <p>ألذ الأكلات - أسرع توصيل</p>
                    <p class="small">توصيل سريع | جودة عالية | خدمة 24 ساعة</p>
                </div>
                <div class="col-md-4">
                    <h5><i class="fas fa-link"></i> روابط سريعة</h5>
                    <p><a href="{{ url('/menu') }}" style="color: #e67e22; text-decoration: none;">🍕 قائمة الطعام</a>
                    </p>
                    <p><a href="{{ url('/orders') }}" style="color: #e67e22; text-decoration: none;">📦 طلباتي</a></p>
                    <p><a href="{{ url('/track-order') }}" style="color: #e67e22; text-decoration: none;">📍 تتبع
                            طلب</a></p>
                </div>
                <div class="col-md-4">
                    <h5><i class="fas fa-headset"></i> تواصل معنا</h5>
                    <p><i class="fas fa-phone"></i> <strong>772545955</strong></p>
                    <p><i class="fab fa-whatsapp"></i> <strong>772545955</strong></p>
                    <p><i class="fas fa-envelope"></i> info@restaurant.com</p>
                </div>
            </div>
            <hr style="background: #e67e22; margin: 20px 0;">
            <div class="text-center">
                <p>© 2026 مطعمي - جميع الحقوق محفوظة</p>
                <p style="font-size: 12px;">نظام تتبع الطلبات الفوري 🚀 | أسرع توصيل - ألذ الأكلات</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    @stack('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // تهيئة localStorage للسلة
        if (!localStorage.getItem('cart')) {
            localStorage.setItem('cart', JSON.stringify([]));
        }

        // تحديث عدد السلة في كل الصفحات
        function updateCartCount() {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            let count = cart.reduce((sum, item) => sum + item.quantity, 0);
            $('#cart-count').text(count);
        }

        $(document).ready(function() {
            updateCartCount();
        });
    </script>
</body>

</html>
