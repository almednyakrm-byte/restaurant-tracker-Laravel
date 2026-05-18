@extends('admin.layouts.app')

@section('title', 'إدارة المستخدمين والصلاحيات')

@section('content')
    <div class="card shadow">
        <div class="card-header bg-warning d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-users-cog"></i> إدارة المستخدمين والصلاحيات</h5>
            <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addUserModal">
                <i class="fas fa-user-plus"></i> إضافة مستخدم جديد
            </button>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th><i class="fas fa-user"></i> الاسم</th>
                            <th><i class="fas fa-envelope"></i> البريد</th>
                            <th><i class="fas fa-phone"></i> الهاتف</th>
                            <th><i class="fas fa-tag"></i> الدور الحالي</th>
                            <th><i class="fas fa-key"></i> تغيير الصلاحية</th>
                            <th><i class="fas fa-trash"></i> حذف</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>
                                    @if ($user->role == 'admin')
                                        <i class="fas fa-crown text-danger"></i>
                                    @elseif($user->role == 'driver')
                                        <i class="fas fa-motorcycle text-primary"></i>
                                    @else
                                        <i class="fas fa-user text-success"></i>
                                    @endif
                                    {{ $user->name }}
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone ?? '-' }}</td>
                                <td>
                                    @if ($user->role == 'admin')
                                        <span class="badge bg-danger"><i class="fas fa-crown"></i> مدير</span>
                                    @elseif($user->role == 'driver')
                                        <span class="badge bg-primary"><i class="fas fa-motorcycle"></i> مندوب</span>
                                    @else
                                        <span class="badge bg-success"><i class="fas fa-user"></i> عميل</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <form method="POST" action="{{ route('admin.users.role', $user->id) }}"
                                            style="display: inline;">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="role" value="admin">
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                {{ $user->id == auth()->id() ? 'disabled' : '' }}>
                                                <i class="fas fa-crown"></i> مدير
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.role', $user->id) }}"
                                            style="display: inline;">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="role" value="driver">
                                            <button type="submit" class="btn btn-sm btn-primary">
                                                <i class="fas fa-motorcycle"></i> مندوب
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.role', $user->id) }}"
                                            style="display: inline;">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="role" value="customer">
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="fas fa-user"></i> عميل
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                <td>
                                    @if ($user->id != auth()->id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}"
                                            onsubmit="return confirm('هل أنت متأكد؟')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted">لا يمكن حذف نفسك</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">لا يوجد مستخدمين</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $users->links() }}
        </div>
    </div>

    <!-- Modal إضافة مستخدم -->
    <div class="modal fade" id="addUserModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-user-plus"></i> إضافة مستخدم جديد</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('admin.users.store') }}">
                    @csrf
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
                            <input type="text" name="phone" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>العنوان</label>
                            <input type="text" name="address" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>الدور</label>
                            <select name="role" class="form-control" required>
                                <option value="customer">👤 عميل</option>
                                <option value="driver">🏍️ مندوب</option>
                                <option value="admin">👑 مدير</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>كلمة المرور</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-success">إضافة المستخدم</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // إخفاء الرسائل بعد 3 ثواني
            setTimeout(() => $('.alert').fadeOut(500), 3000);
        });
    </script>
@endsection
