@extends('admin.layouts.app')

@section('title', 'إدارة المستخدمين والصلاحيات')

@section('content')
    <style>
        .role-btn {
            transition: 0.3s;
            margin: 2px;
        }

        .role-btn:hover {
            transform: scale(1.05);
        }

        .admin-role {
            background: #e74c3c;
            color: white;
            border: none;
        }

        .driver-role {
            background: #3498db;
            color: white;
            border: none;
        }

        .customer-role {
            background: #2ecc71;
            color: white;
            border: none;
        }

        .user-card {
            transition: 0.3s;
            border-radius: 15px;
        }

        .user-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
    </style>

    <div class="card shadow">
        <div class="card-header bg-warning d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-users-cog"></i> إدارة المستخدمين والصلاحيات</h5>
            <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addUserModal">
                <i class="fas fa-user-plus"></i> إضافة مستخدم جديد
            </button>
        </div>
        <div class="card-body">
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
                            <th><i class="fas fa-lock"></i> تغيير كلمة المرور</th>
                            <th><i class="fas fa-trash"></i> حذف</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr class="user-card">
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
                                        <button class="btn btn-sm admin-role change-role" data-id="{{ $user->id }}"
                                            data-role="admin">
                                            <i class="fas fa-crown"></i> مدير
                                        </button>
                                        <button class="btn btn-sm driver-role change-role" data-id="{{ $user->id }}"
                                            data-role="driver">
                                            <i class="fas fa-motorcycle"></i> مندوب
                                        </button>
                                        <button class="btn btn-sm customer-role change-role" data-id="{{ $user->id }}"
                                            data-role="customer">
                                            <i class="fas fa-user"></i> عميل
                                        </button>
                                    </div>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-warning change-password" data-id="{{ $user->id }}"
                                        data-name="{{ $user->name }}">
                                        <i class="fas fa-key"></i> تغيير
                                    </button>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-danger delete-user" data-id="{{ $user->id }}"
                                        data-name="{{ $user->name }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">لا يوجد مستخدمين</td>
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
                <form id="addUserForm">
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

    <!-- Modal تغيير كلمة المرور -->
    <div class="modal fade" id="passwordModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title"><i class="fas fa-key"></i> تغيير كلمة المرور</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="passwordForm">
                    @csrf
                    <input type="hidden" id="password-user-id" name="user_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>كلمة المرور الجديدة</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>تأكيد كلمة المرور</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-warning">تغيير كلمة المرور</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // تغيير الصلاحية
            $('.change-role').click(function() {
                let userId = $(this).data('id');
                let newRole = $(this).data('role');
                let roleName = newRole == 'admin' ? 'مدير' : (newRole == 'driver' ? 'مندوب' : 'عميل');

                Swal.fire({
                    title: 'تغيير الصلاحية',
                    text: `هل أنت متأكد من تغيير صلاحية هذا المستخدم إلى "${roleName}"؟`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#e67e22',
                    confirmButtonText: 'نعم، تغيير',
                    cancelButtonText: 'إلغاء'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/admin/users/${userId}/role`,
                            type: 'PUT',
                            data: {
                                _token: '{{ csrf_token() }}',
                                role: newRole
                            },
                            success: function() {
                                Swal.fire('تم التغيير!',
                                    'تم تغيير صلاحية المستخدم بنجاح', 'success');
                                location.reload();
                            },
                            error: function() {
                                Swal.fire('خطأ!', 'حدث خطأ أثناء تغيير الصلاحية',
                                    'error');
                            }
                        });
                    }
                });
            });

            // تغيير كلمة المرور
            $('.change-password').click(function() {
                $('#password-user-id').val($(this).data('id'));
                $('#passwordModal').modal('show');
            });

            $('#passwordForm').submit(function(e) {
                e.preventDefault();
                let userId = $('#password-user-id').val();
                let password = $('input[name="password"]').val();
                let passwordConfirmation = $('input[name="password_confirmation"]').val();

                if (password !== passwordConfirmation) {
                    Swal.fire('خطأ!', 'كلمة المرور وتأكيدها غير متطابقين', 'error');
                    return;
                }

                $.ajax({
                    url: `/admin/users/${userId}/password`,
                    type: 'PUT',
                    data: {
                        _token: '{{ csrf_token() }}',
                        password: password,
                        password_confirmation: passwordConfirmation
                    },
                    success: function() {
                        Swal.fire('تم التغيير!', 'تم تغيير كلمة المرور بنجاح', 'success');
                        $('#passwordModal').modal('hide');
                        $('#passwordForm')[0].reset();
                    },
                    error: function() {
                        Swal.fire('خطأ!', 'حدث خطأ أثناء تغيير كلمة المرور', 'error');
                    }
                });
            });

            // إضافة مستخدم
            $('#addUserForm').submit(function(e) {
                e.preventDefault();
                let formData = $(this).serialize();

                $.ajax({
                    url: '{{ route('admin.users.store') }}',
                    type: 'POST',
                    data: formData,
                    success: function() {
                        Swal.fire('تم الإضافة!', 'تم إضافة المستخدم بنجاح', 'success');
                        location.reload();
                    },
                    error: function() {
                        Swal.fire('خطأ!', 'حدث خطأ أثناء إضافة المستخدم', 'error');
                    }
                });
            });

            // حذف مستخدم
            $('.delete-user').click(function() {
                let userId = $(this).data('id');
                let userName = $(this).data('name');

                Swal.fire({
                    title: 'حذف المستخدم',
                    text: `هل أنت متأكد من حذف المستخدم "${userName}"؟`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'نعم، حذف',
                    cancelButtonText: 'إلغاء'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/admin/users/${userId}`,
                            type: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function() {
                                Swal.fire('تم الحذف!', 'تم حذف المستخدم بنجاح',
                                    'success');
                                location.reload();
                            },
                            error: function() {
                                Swal.fire('خطأ!', 'حدث خطأ أثناء حذف المستخدم',
                                'error');
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection
