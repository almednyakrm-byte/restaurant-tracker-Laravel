@extends('admin.layouts.app')

@section('title', 'إدارة الطلبات')

@section('content')
<div class="card shadow">
    <div class="card-header bg-warning">
        <h5 class="mb-0"><i class="fas fa-truck"></i> إدارة الطلبات</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>رقم الطلب</th>
                        <th>العميل</th>
                        <th>المندوب</th>
                        <th>الإجمالي</th>
                        <th>الحالة</th>
                        <th>التاريخ</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->user->name ?? '-' }}</td>
                        <td>{{ $order->driver->name ?? 'لم يعين' }}</td>
                        <td>{{ $order->total }} ر.س</td>
                        <td>
                            <select class="form-select form-select-sm status-select" data-id="{{ $order->id }}" style="width: 130px;">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>⏳ قيد الانتظار</option>
                                <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>✅ تم التأكيد</option>
                                <option value="preparing" {{ $order->status == 'preparing' ? 'selected' : '' }}>🍳 جاري التحضير</option>
                                <option value="ready" {{ $order->status == 'ready' ? 'selected' : '' }}>🚀 جاهز للتوصيل</option>
                                <option value="on_delivery" {{ $order->status == 'on_delivery' ? 'selected' : '' }}>🏍️ قيد التوصيل</option>
                                <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>🏠 تم التوصيل</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>❌ ملغي</option>
                            </select>
                        </td>
                        <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $orders->links() }}
    </div>
</div>

<script>
$(document).ready(function() {
    $('.status-select').change(function() {
        let id = $(this).data('id');
        let status = $(this).val();

        $.ajax({
            url: '/admin/orders/' + id + '/status',
            type: 'PUT',
            data: { status: status, _token: '{{ csrf_token() }}' },
            success: function(response) {
                if (response.success) {
                    alert('✅ ' + response.message);
                }
            },
            error: function() {
                alert('❌ حدث خطأ');
                location.reload();
            }
        });
    });
});
</script>
@endsection
