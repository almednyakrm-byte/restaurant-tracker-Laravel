@extends('admin.layouts.app')

@section('title', 'إدارة المناديب')

@section('content')
<div class="card shadow">
    <div class="card-header bg-warning d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-motorcycle"></i> إدارة المناديب</h5>
        <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addDriverModal">
            <i class="fas fa-plus"></i> إضافة مندوب
        </button>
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
                        <th>الحالة</th>
                        <th>تاريخ التسجيل</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($drivers as $driver)
                    <tr>
                        <td>{{ $driver->id }}</td>
                        <td>{{ $driver->name }}</td>
                        <td>{{ $driver->email }}</td>
                        <td>{{ $driver->phone }}</td>
                        <td>
                            <span class="badge {{ $driver->is_available ? 'bg-success' : 'bg-danger' }}">
                                {{ $driver->is_available ? 'متفرغ' : 'مشغول' }}
                            </span>
                        </td>
                        <td>{{ $driver->created_at->format('Y-m-d') }}</td>
                        <td>
                            <button class="btn btn-sm btn-warning toggle-availability" data-id="{{ $driver->id }}" data-status="{{ $driver->is_available }}">
                                <i class="fas fa-exchange-alt"></i>
                            </button>
                            <button class="btn btn-sm btn-danger delete-driver" data-id="{{ $driver->id }}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                        <tr><td colspan="7" class="text-center">لا يوجد مناديب</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $drivers->links() }}
    </div>
</div>

<!-- Modal إضافة مندوب -->
<div class="modal fade" id="addDriverModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.drivers.store') }}">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-user-plus"></i> إضافة مندوب جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>الاسم الكامل</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>البريد الإلكتروني</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>رقم الهاتف</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>كلمة المرور</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-success">إضافة</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('.toggle-availability').click(function() {
        let id = $(this).data('id');
        $.ajax({
            url: '/admin/drivers/' + id + '/toggle',
            type: 'PUT',
            data: { _token: '{{ csrf_token() }}' },
            success: function() { location.reload(); }
        });
    });

    $('.delete-driver').click(function() {
        if (confirm('هل أنت متأكد من حذف هذا المندوب؟')) {
            let id = $(this).data('id');
            $.ajax({
                url: '/admin/drivers/' + id,
                type: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function() { location.reload(); }
            });
        }
    });
});
</script>
@endsection
