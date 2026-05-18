@extends('admin.layouts.app')

@section('title', 'تفاصيل الطلب')

@section('content')
<div class="card shadow">
    <div class="card-header bg-warning">
        <h5 class="mb-0"><i class="fas fa-receipt"></i> تفاصيل الطلب #{{ $order->order_number }}</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6>معلومات العميل</h6>
                <p><strong>الاسم:</strong> {{ $order->user->name ?? '-' }}</p>
                <p><strong>الهاتف:</strong> {{ $order->phone }}</p>
                <p><strong>العنوان:</strong> {{ $order->address }}</p>
            </div>
            <div class="col-md-6">
                <h6>معلومات التوصيل</h6>
                <p><strong>المندوب:</strong> {{ $order->driver->name ?? 'لم يعين' }}</p>
                <p><strong>الحالة:</strong> {{ $order->getStatusText() }}</p>
                <p><strong>تاريخ الطلب:</strong> {{ $order->created_at->format('Y-m-d H:i') }}</p>
            </div>
        </div>

        <h6 class="mt-4">المنتجات المطلوبة</h6>
        <table class="table">
            <thead>
                <tr><th>المنتج</th><th>الكمية</th><th>السعر</th><th>الإجمالي</th></tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->menuItem->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ $item->price }} ر.س</td>
                    <td>{{ $item->price * $item->quantity }} ر.س</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr><td colspan="3" class="text-end"><strong>المجموع الفرعي:</strong></td><td>{{ $order->subtotal }} ر.س</td></tr>
                <tr><td colspan="3" class="text-end"><strong>رسوم التوصيل:</strong></td><td>{{ $order->delivery_fee }} ر.س</td></tr>
                <tr><td colspan="3" class="text-end"><strong>الإجمالي:</strong></td><td><strong>{{ $order->total }} ر.س</strong></td></tr>
            </tfoot>
        </table>

        <a href="{{ route('admin.orders') }}" class="btn btn-secondary">← رجوع</a>
    </div>
</div>
@endsection
