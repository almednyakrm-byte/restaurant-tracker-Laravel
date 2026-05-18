@extends('admin.layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
    <div class="row">
        <div class="col-12">
            <h2><i class="fas fa-tachometer-alt"></i> لوحة التحكم</h2>
            <p>مرحباً {{ Auth::user()->name }}، إليك ملخص النشاطات</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <i class="fas fa-shopping-cart fa-2x mb-2"></i>
                    <h3>{{ \App\Models\Order::count() }}</h3>
                    <p>إجمالي الطلبات</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                    <h3>{{ \App\Models\Order::where('status', 'delivered')->count() }}</h3>
                    <p>مكتملة</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark">
                <div class="card-body text-center">
                    <i class="fas fa-truck fa-2x mb-2"></i>
                    <h3>{{ \App\Models\Order::where('status', 'on_delivery')->count() }}</h3>
                    <p>قيد التوصيل</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <i class="fas fa-ban fa-2x mb-2"></i>
                    <h3>{{ \App\Models\Order::where('status', 'cancelled')->count() }}</h3>
                    <p>ملغية</p>
                </div>
            </div>
        </div>
    </div>
@endsection
