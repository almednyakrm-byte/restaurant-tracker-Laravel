@extends('admin.layouts.app')

@section('title', 'التقارير والإحصائيات')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header bg-warning">
                <h5 class="mb-0"><i class="fas fa-chart-line"></i> التقارير والإحصائيات</h5>
            </div>
            <div class="card-body">
                <!-- بطاقات الإحصائيات -->
                <div class="row mb-4" id="stats-cards">
                    <div class="col-md-3 mb-3">
                        <div class="card bg-primary text-white shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-shopping-cart fa-2x mb-2"></i>
                                <h6 class="mb-1">إجمالي الطلبات</h6>
                                <h3 id="total-orders" class="mb-0">-</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card bg-success text-white shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-check-circle fa-2x mb-2"></i>
                                <h6 class="mb-1">الطلبات المكتملة</h6>
                                <h3 id="completed-orders" class="mb-0">-</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card bg-warning text-dark shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-truck fa-2x mb-2"></i>
                                <h6 class="mb-1">قيد التوصيل</h6>
                                <h3 id="delivery-orders" class="mb-0">-</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card bg-danger text-white shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-ban fa-2x mb-2"></i>
                                <h6 class="mb-1">الطلبات الملغية</h6>
                                <h3 id="cancelled-orders" class="mb-0">-</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- المخطط البياني والملخص -->
                <div class="row">
                    <div class="col-md-7">
                        <div class="card shadow-sm">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-chart-bar"></i> حركة الطلبات الأسبوعية</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="weeklyOrdersChart" height="250"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="card shadow-sm">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-chart-pie"></i> ملخص سريع</h6>
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-3 pb-2 border-bottom">
                                    <span><i class="fas fa-users text-primary"></i> إجمالي العملاء:</span>
                                    <strong id="total-customers" class="text-primary">-</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-3 pb-2 border-bottom">
                                    <span><i class="fas fa-motorcycle text-warning"></i> إجمالي المناديب:</span>
                                    <strong id="total-drivers" class="text-warning">-</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-3 pb-2 border-bottom">
                                    <span><i class="fas fa-dollar-sign text-success"></i> إجمالي الإيرادات:</span>
                                    <strong id="total-revenue" class="text-success">-</strong>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span><i class="fas fa-chart-line text-info"></i> متوسط الطلب:</span>
                                    <strong id="average-order" class="text-info">-</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- آخر الطلبات -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card shadow-sm">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-list"></i> آخر 10 طلبات</h6>
                            </div>
                            <div class="card-body" id="recent-orders-table">
                                <div class="text-center py-4">
                                    <div class="spinner-border text-warning"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    let weeklyChart = null;

    $.ajax({
        url: '/api/admin/reports-stats',
        headers: {'Authorization': 'Bearer ' + localStorage.getItem('token')},
        success: function(response) {
            if (response.success) {
                $('#total-orders').text(response.data.total_orders);
                $('#completed-orders').text(response.data.completed_orders);
                $('#delivery-orders').text(response.data.delivery_orders);
                $('#cancelled-orders').text(response.data.cancelled_orders);
                $('#total-customers').text(response.data.total_customers);
                $('#total-drivers').text(response.data.total_drivers);
                $('#total-revenue').text(response.data.total_revenue.toFixed(2) + ' ر.س');

                let avg = response.data.total_orders > 0 ? (response.data.total_revenue / response.data.total_orders).toFixed(2) : 0;
                $('#average-order').text(avg + ' ر.س');

                if (weeklyChart) weeklyChart.destroy();
                weeklyChart = new Chart($('#weeklyOrdersChart'), {
                    type: 'bar',
                    data: {
                        labels: ['الأسبوع 4', 'الأسبوع 3', 'الأسبوع 2', 'هذا الأسبوع'],
                        datasets: [{
                            label: 'عدد الطلبات',
                            data: response.data.weekly_orders || [0, 0, 0, 0],
                            backgroundColor: '#e67e22',
                            borderRadius: 10,
                            barPercentage: 0.6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: { legend: { position: 'top' } }
                    }
                });
            }
        }
    });

    $.ajax({
        url: '/api/admin/recent-orders',
        headers: {'Authorization': 'Bearer ' + localStorage.getItem('token')},
        success: function(response) {
            if (response.success && response.data.length > 0) {
                let html = '<div class="table-responsive"><table class="table table-hover table-sm">';
                html += '<thead><tr><th>#</th><th>رقم الطلب</th><th>العميل</th><th>الإجمالي</th><th>الحالة</th><th>التاريخ</th></tr></thead><tbody>';

                response.data.forEach(order => {
                    let statusBadge = getStatusBadge(order.status);
                    html += `<tr>
                        <td>${order.id}</td>
                        <td>${order.order_number}</td>
                        <td>${order.customer_name}</td>
                        <td>${order.total} ر.س</td>
                        <td>${statusBadge}</td>
                        <td>${new Date(order.created_at).toLocaleDateString('ar')}</td>
                    </tr>`;
                });

                html += '</tbody></table></div>';
                $('#recent-orders-table').html(html);
            } else {
                $('#recent-orders-table').html('<div class="text-center py-4"><i class="fas fa-inbox fa-3x text-muted"></i><br>لا توجد طلبات</div>');
            }
        },
        error: function() {
            $('#recent-orders-table').html('<div class="text-center py-4 text-danger">حدث خطأ في جلب البيانات</div>');
        }
    });

    function getStatusBadge(status) {
        const badges = {
            'pending': '<span class="badge bg-secondary"><i class="fas fa-clock"></i> قيد الانتظار</span>',
            'confirmed': '<span class="badge bg-info"><i class="fas fa-check-circle"></i> تم التأكيد</span>',
            'preparing': '<span class="badge bg-primary"><i class="fas fa-cooking"></i> جاري التحضير</span>',
            'ready': '<span class="badge bg-success"><i class="fas fa-check"></i> جاهز</span>',
            'on_delivery': '<span class="badge bg-warning"><i class="fas fa-truck"></i> قيد التوصيل</span>',
            'delivered': '<span class="badge bg-success"><i class="fas fa-home"></i> تم التوصيل</span>',
            'cancelled': '<span class="badge bg-danger"><i class="fas fa-times"></i> ملغي</span>'
        };
        return badges[status] || '<span class="badge bg-secondary">' + status + '</span>';
    }
});
</script>
@endsection
