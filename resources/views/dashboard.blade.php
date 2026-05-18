@extends('layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
    <div style="text-align: center; padding: 50px 20px;">
        @if (Auth::user()->role == 'admin')
            <div class="admin-welcome">
                <h1>👑 مرحباً {{ Auth::user()->name }}!</h1>
                <p style="font-size: 18px; color: #e74c3c; margin: 20px 0;">أنت مسجل كـ <strong>مدير النظام</strong></p>
                <p>لديك صلاحية الوصول إلى: إدارة الطلبات، المناديب، قائمة الطعام، العملاء، التقارير</p>
                <a href="{{ url('/admin') }}" class="btn btn-danger mt-3">👑 الذهاب إلى لوحة التحكم</a>
            </div>
        @elseif(Auth::user()->role == 'driver')
            <div class="driver-welcome">
                <h1>🏍️ مرحباً {{ Auth::user()->name }}!</h1>
                <p style="font-size: 18px; color: #3498db; margin: 20px 0;">أنت مسجل كـ <strong>مندوب توصيل</strong></p>
                <p>يمكنك قبول الطلبات، تحديث موقعك، وتسليم الطلبات للعملاء</p>
                <a href="{{ url('/driver') }}" class="btn btn-primary mt-3">🏍️ الذهاب إلى لوحة المندوب</a>
            </div>
        @else
            <div class="customer-welcome">
                <h1>👤 مرحباً {{ Auth::user()->name }}!</h1>
                <p style="font-size: 18px; color: #2ecc71; margin: 20px 0;">أنت مسجل كـ <strong>عميل</strong></p>
                <p>يمكنك طلب الأكل، تتبع طلباتك، ومشاهدة تاريخ الطلبات</p>
                <a href="{{ url('/menu') }}" class="btn btn-success mt-3">🍕 ابدأ الطلب الآن</a>
            </div>
        @endif
    </div>

    <style>
        .admin-welcome {
            background: linear-gradient(135deg, #ffe8e8, #ffd4d4);
            padding: 40px;
            border-radius: 20px;
        }

        .driver-welcome {
            background: linear-gradient(135deg, #e8f4ff, #d4e8ff);
            padding: 40px;
            border-radius: 20px;
        }

        .customer-welcome {
            background: linear-gradient(135deg, #e8ffe8, #d4ffd4);
            padding: 40px;
            border-radius: 20px;
        }
    </style>
@endsection
