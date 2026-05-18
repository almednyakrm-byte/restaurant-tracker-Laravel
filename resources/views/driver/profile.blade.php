@extends('driver.layouts.app')

@section('title', 'الملف الشخصي')

@section('content')
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card shadow">
                <div class="card-header bg-warning">
                    <h5 class="mb-0"><i class="fas fa-user-circle"></i> الملف الشخصي</h5>
                </div>
                <div class="card-body text-center">
                    <div style="font-size: 80px;">
                        <i class="fas fa-motorcycle text-primary"></i>
                    </div>
                    <h3>{{ Auth::user()->name }}</h3>
                    <p class="text-muted">{{ Auth::user()->role == 'driver' ? 'مندوب توصيل' : 'عميل' }}</p>
                    <hr>
                    <div class="text-start">
                        <p><i class="fas fa-envelope"></i> <strong>البريد:</strong> {{ Auth::user()->email }}</p>
                        <p><i class="fas fa-phone"></i> <strong>الهاتف:</strong> {{ Auth::user()->phone ?? 'غير مضاف' }}</p>
                        <p><i class="fas fa-map-marker-alt"></i> <strong>العنوان:</strong>
                            {{ Auth::user()->address ?? 'غير مضاف' }}</p>
                        <p><i class="fas fa-calendar"></i> <strong>تاريخ التسجيل:</strong>
                            {{ Auth::user()->created_at->format('Y-m-d') }}</p>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-center gap-3">
                        <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                            <i class="fas fa-edit"></i> تعديل الملف
                        </button>
                        <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                            <i class="fas fa-key"></i> تغيير كلمة المرور
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal تعديل الملف -->
    <div class="modal fade" id="editProfileModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title">تعديل الملف الشخصي</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('driver.profile.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>الاسم</label>
                            <input type="text" name="name" class="form-control" value="{{ Auth::user()->name }}"
                                required>
                        </div>
                        <div class="mb-3">
                            <label>رقم الهاتف</label>
                            <input type="text" name="phone" class="form-control" value="{{ Auth::user()->phone }}">
                        </div>
                        <div class="mb-3">
                            <label>العنوان</label>
                            <input type="text" name="address" class="form-control" value="{{ Auth::user()->address }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-warning">حفظ التغييرات</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal تغيير كلمة المرور -->
    <div class="modal fade" id="changePasswordModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h5 class="modal-title">تغيير كلمة المرور</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('driver.password.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>كلمة المرور الحالية</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>كلمة المرور الجديدة</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>تأكيد كلمة المرور الجديدة</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-info">تغيير كلمة المرور</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
