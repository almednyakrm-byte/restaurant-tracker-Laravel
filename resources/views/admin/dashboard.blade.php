@extends('admin.layouts.app')

@section('title', 'الرئيسية')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2><i class="fas fa-tachometer-alt"></i> لوحة التحكم</h2>
        <p>مرحباً {{ Auth::user()->name }}، إليك ملخص النشاطات اليومية</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-3">
        <div class="stat-card">
            <i class="fas fa-shopping-cart"></i>
            <h3 id="total-orders">0</h3>
            <p class="text-muted">إجمالي الطلبات</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <i class="fas fa-clock"></i>
            <h3 id="pending-orders">0</h3>
            <p class="text-muted">طلبات معلقة</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <i class="fas fa-truck"></i>
            <h3 id="delivery-orders">0</h3>
            <p class="text-muted">قيد التوصيل</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <i class="fas fa-check-circle"></i>
            <h3 id="completed-orders">0</h3>
            <p class="text-muted">مكتملة</p>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-warning">
                <h5 class="mb-0"><i class="fas fa-chart-line"></i> آخر الطلبات</h5>
            </div>
            <div class="card-body" id="recent-orders" style="max-height: 400px; overflow-y: auto;">
                <div class="text-center py-5">
                    <div class="spinner-border text-warning"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-warning">
                <h5 class="mb-0"><i class="fas fa-chart-pie"></i> إحصائيات سريعة</h5>
            </div>
            <div class="card-body">
                <canvas id="ordersChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// جلب الإحصائيات
$.ajax({
    url: '/api/admin/stats',
    headers: {'Authorization': 'Bearer ' + localStorage.getItem('token')},
    success: function(response) {
        if (response.success) {
            $('#total-orders').text(response.data.total_orders);
            $('#pending-orders').text(response.data.pending_orders);
            $('#delivery-orders').text(response.data.delivery_orders);
            $('#completed-orders').text(response.data.completed_orders);
        }
    }
});

// جلب آخر الطلبات
$.ajax({
    url: '/api/admin/recent-orders',
    headers: {'Authorization': 'Bearer ' + localStorage.getItem('token')},
    success: function(response) {
        if (response.success && response.data.length > 0) {
            let html = '<div class="table-responsive"><table class="table table-hover"><thead><tr><th>#</th><th>العميل</th><th>الإجمالي</th><th>الحالة</th><th>تاريخ</th><th></th></tr></thead><tbody>';
            response.data.forEach(order => {
                let statusBadge = getStatusBadge(order.status);
                html += `<tr>
                    <td>${order.order_number}</td>
                    <td>${order.customer_name}</td>
                    <td>${order.total} ر.س</td>
                    <td>${statusBadge}</td>
                    <td>${new Date(order.created_at).toLocaleDateString('ar')}</td>
                    <td><a href="/admin/orders/${order.id}" class="btn btn-sm btn-info">تفاصيل</a></td>
                </tr>`;
            });
            html += '</tbody></table></div>';
            $('#recent-orders').html(html);
        } else {
            $('#recent-orders').html('<div class="text-center py-5"><i class="fas fa-inbox fa-3x text-muted"></i><br>لا توجد طلبات</div>');
        }
    }
});

function getStatusBadge(status) {
    const badges = {
        'pending': '<span class="badge bg-secondary">قيد الانتظار</span>',
        'confirmed': '<span class="badge bg-info">تم التأكيد</span>',
        'preparing': '<span class="badge bg-primary">جاري التحضير</span>',
        'ready': '<span class="badge bg-success">جاهز</span>',
        'on_delivery': '<span class="badge bg-warning">قيد التوصيل</span>',
        'delivered': '<span class="badge bg-success">تم التوصيل</span>',
        'cancelled': '<span class="badge bg-danger">ملغي</span>'
    };
    return badges[status] || status;
}
</script>
@endsection
