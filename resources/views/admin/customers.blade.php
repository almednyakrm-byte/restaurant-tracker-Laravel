@extends('admin.layouts.app')

@section('title', 'إدارة العملاء')

@section('content')
<div class="card shadow">
    <div class="card-header bg-warning">
        <h5 class="mb-0"><i class="fas fa-users"></i> إدارة العملاء</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الاسم</th>
                        <th>البريد الإلكتروني</th>
                        <th>الهاتف</th>
                        <th>العنوان</th>
                        <th>عدد الطلبات</th>
                        <th>تاريخ التسجيل</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                    <tr>
                        <td>{{ $customer->id }}</td>
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->phone ?? '-' }}</td>
                        <td>{{ Str::limit($customer->address ?? '-', 30) }}</td>
                        <td>{{ $customer->orders_count ?? 0 }}</td>
                        <td>{{ $customer->created_at->format('Y-m-d') }}</td>
                    </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-5">
                            <i class="fas fa-users fa-3x text-muted mb-3 d-block"></i>
                            لا يوجد عملاء
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
