@extends('driver.layouts.app')

@section('title', 'الرئيسية')

@section('content')
    <style>
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .order-card {
            background: white;
            border-radius: 15px;
            padding: 15px;
            margin-bottom: 15px;
            transition: 0.3s;
        }

        .order-card:hover {
            transform: translateX(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-accept {
            background: #28a745;
            color: white;
            border: none;
        }

        .btn-start {
            background: #e67e22;
            color: white;
            border: none;
        }

        .btn-complete {
            background: #17a2b8;
            color: white;
            border: none;
        }

        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
        }
    </style>

    <!-- الإحصائيات -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="stat-card shadow-sm">
                <i class="fas fa-clock fa-2x text-warning"></i>
                <h3 class="mt-2">{{ count($myOrders) }}</h3>
                <p class="text-muted mb-0">طلبات قيد التوصيل</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card shadow-sm">
                <i class="fas fa-check-circle fa-2x text-success"></i>
                <h3 class="mt-2">{{ $completedToday }}</h3>
                <p class="text-muted mb-0">تم تسليمها اليوم</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card shadow-sm">
                <i class="fas fa-trophy fa-2x text-primary"></i>
                <h3 class="mt-2">{{ $totalCompleted }}</h3>
                <p class="text-muted mb-0">إجمالي التسليمات</p>
            </div>
        </div>
    </div>

    <!-- تبديل حالة التوفر -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-toggle-on fa-2x text-warning"></i>
                        <strong class="ms-2">حالة التوفر:</strong>
                        <span class="badge {{ $driver->is_available ? 'bg-success' : 'bg-danger' }} ms-2">
                            {{ $driver->is_available ? 'متفرغ للعمل' : 'غير متفرغ حالياً' }}
                        </span>
                    </div>
                    <form method="POST" action="{{ route('driver.toggle.availability') }}">
                        @csrf
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-exchange-alt"></i> تغيير الحالة
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- طلباتي الحالية -->
    <div id="my-orders" class="row mb-5">
        <div class="col-12">
            <h4><i class="fas fa-truck"></i> طلباتي الحالية</h4>
            <hr>
        </div>
        @forelse($myOrders as $order)
            <div class="col-md-6">
                <div class="order-card shadow-sm">
                    <div class="d-flex justify-content-between">
                        <h6><i class="fas fa-receipt"></i> {{ $order->order_number }}</h6>
                        <span class="status-badge bg-warning">🚚 قيد التوصيل</span>
                    </div>
                    <p class="mt-2 mb-1"><i class="fas fa-user"></i> العميل: {{ $order->user->name }}</p>
                    <p class="mb-1"><i class="fas fa-map-marker-alt"></i> {{ $order->address }}</p>
                    <p class="mb-1"><i class="fas fa-phone"></i> {{ $order->phone }}</p>
                    <p class="mb-1"><i class="fas fa-money-bill"></i> المبلغ: {{ $order->total }} ر.س</p>
                    <hr>
                    <div class="d-flex gap-2">
                        <a href="{{ route('driver.order.details', $order->id) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i> تفاصيل
                        </a>
                        <button class="btn btn-sm btn-success complete-order" data-id="{{ $order->id }}">
                            <i class="fas fa-check"></i> تم التوصيل
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">لا توجد طلبات حالياً</div>
            </div>
        @endforelse
    </div>

    <!-- الطلبات المتاحة -->
    <div id="available" class="row">
        <div class="col-12">
            <h4><i class="fas fa-clipboard-list"></i> طلبات متاحة للتوصيل</h4>
            <hr>
        </div>
        @forelse($availableOrders as $order)
            <div class="col-md-6">
                <div class="order-card shadow-sm">
                    <div class="d-flex justify-content-between">
                        <h6><i class="fas fa-receipt"></i> {{ $order->order_number }}</h6>
                        <span class="status-badge bg-success">✅ جاهز للتوصيل</span>
                    </div>
                    <p class="mt-2 mb-1"><i class="fas fa-user"></i> العميل: {{ $order->user->name }}</p>
                    <p class="mb-1"><i class="fas fa-map-marker-alt"></i> {{ $order->address }}</p>
                    <p class="mb-1"><i class="fas fa-phone"></i> {{ $order->phone }}</p>
                    <p class="mb-1"><i class="fas fa-money-bill"></i> المبلغ: {{ $order->total }} ر.س</p>
                    <hr>
                    <form method="POST" action="{{ route('driver.order.accept', $order->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-accept w-100">
                            <i class="fas fa-hand-peace"></i> قبول الطلب
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">لا توجد طلبات متاحة حالياً</div>
            </div>
        @endforelse
    </div>

    <script>
        // إكمال الطلب
        $('.complete-order').click(function() {
            const orderId = $(this).data('id');
            if (confirm('هل أنت متأكد من تسليم هذا الطلب؟')) {
                $.ajax({
                    url: `/driver/order/${orderId}/complete`,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function() {
                        location.reload();
                    }
                });
            }
        });
    </script>
@endsection
