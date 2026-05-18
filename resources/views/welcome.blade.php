@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')
    <div style="text-align: center; padding: 80px 20px;">
        <h1 style="font-size: 48px; color: #e67e22;">🍕 مطعمي</h1>
        <p style="font-size: 20px; margin: 20px 0;">ألذ الأكلات - أسرع توصيل</p>

        <!-- رقم الهاتف -->
        <div class="bg-warning py-2 px-4 rounded-pill d-inline-block mb-4">
            <i class="fas fa-phone"></i> <strong>📞 للطلب والاستفسار: 772545955</strong>
        </div>

        @auth
            @if (Auth::user()->role == 'admin')
                <a href="{{ url('/admin') }}"
                    style="background: #e74c3c; color: white; padding: 12px 30px; text-decoration: none; border-radius: 25px; display: inline-block;">
                    👑 الذهاب إلى لوحة التحكم
                </a>
            @elseif (Auth::user()->role == 'driver')
                <a href="{{ url('/driver') }}"
                    style="background: #3498db; color: white; padding: 12px 30px; text-decoration: none; border-radius: 25px; display: inline-block;">
                    🏍️ الذهاب إلى لوحة المندوب
                </a>
            @else
                <a href="{{ url('/menu') }}"
                    style="background: #e67e22; color: white; padding: 12px 30px; text-decoration: none; border-radius: 25px; display: inline-block;">
                    🍕 اطلب الآن
                </a>
            @endif
        @else
            <a href="{{ route('login') }}"
                style="background: #e67e22; color: white; padding: 12px 30px; text-decoration: none; border-radius: 25px; display: inline-block;">
                🔐 دخول / تسجيل
            </a>
        @endauth
    </div>

    <!-- مميزات المطعم -->
    <div class="row mt-5 text-center">
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm p-3 border-0">
                <i class="fas fa-truck fa-3x text-warning"></i>
                <h5 class="mt-2">توصيل سريع</h5>
                <p class="text-muted">توصيل خلال 30-45 دقيقة</p>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm p-3 border-0">
                <i class="fas fa-leaf fa-3x text-success"></i>
                <h5 class="mt-2">أكل صحي</h5>
                <p class="text-muted">أفضل المكونات الطازجة</p>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm p-3 border-0">
                <i class="fas fa-headset fa-3x text-primary"></i>
                <h5 class="mt-2">دعم 24 ساعة</h5>
                <p class="text-muted">خدمة عملاء على مدار الساعة</p>
                <p class="fw-bold text-warning">📞 772545955</p>
            </div>
        </div>
    </div>
@endsection
