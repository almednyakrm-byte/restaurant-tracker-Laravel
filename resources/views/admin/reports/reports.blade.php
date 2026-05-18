@extends('admin.layouts.app')

@section('title', 'التقارير')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header bg-warning">
                <h5 class="mb-0"><i class="fas fa-chart-line"></i> التقارير والإحصائيات</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <canvas id="ordersChart" height="250"></canvas>
                    </div>
                    <div class="col-md-6">
                        <div class="alert alert-info">
                            <h6><i class="fas fa-chart-simple"></i> ملخص سريع</h6>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <span>إجمالي الطلبات:</span>
                                <strong id="total-orders">-</strong>
                            </div>
                            <div class="d-flex justify-content-between mt-2">
                                <span>إجمالي العملاء:</span>
                                <strong id="total-customers">-</strong>
                            </div>
                            <div class="d-flex justify-content-between mt-2">
                                <span>إجمالي المناديب:</span>
                                <strong id="total-drivers">-</strong>
                            </div>
                            <div class="d-flex justify-content-between mt-2">
                                <span>إجمالي الإيرادات:</span>
                                <strong id="total-revenue">-</strong>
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
$.ajax({
    url: '/api/admin/reports-stats',
    headers: {'Authorization': 'Bearer ' + localStorage.getItem('token')},
    success: function(response) {
        if (response.success) {
            $('#total-orders').text(response.data.total_orders);
            $('#total-customers').text(response.data.total_customers);
            $('#total-drivers').text(response.data.total_drivers);
            $('#total-revenue').text(response.data.total_revenue + ' ر.س');

            new Chart($('#ordersChart'), {
                type: 'bar',
                data: {
                    labels: ['الأسبوع 1', 'الأسبوع 2', 'الأسبوع 3', 'الأسبوع 4'],
                    datasets: [{
                        label: 'عدد الطلبات',
                        data: response.data.weekly_orders,
                        backgroundColor: '#e67e22'
                    }]
                }
            });
        }
    }
});
</script>
@endsection
