@extends('admin.layouts.app')

@section('title', 'إدارة قائمة الطعام')

@section('content')
    <div class="card shadow">
        <div class="card-header bg-warning d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-pizza-slice"></i> إدارة قائمة الطعام</h5>
            <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addItemModal">
                <i class="fas fa-plus"></i> إضافة صنف جديد
            </button>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>الصورة</th>
                            <th>#</th>
                            <th>الاسم</th>
                            <th>التصنيف</th>
                            <th>السعر</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($menuItems as $item)
                            <tr>
                                <td>
                                    @if ($item->image)
                                        <img src="{{ asset($item->image) }}" width="50" height="50"
                                            style="object-fit: cover; border-radius: 10px;">
                                    @else
                                        <div class="bg-secondary text-white rounded d-flex align-items-center justify-content-center"
                                            style="width: 50px; height: 50px;">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->category->name ?? '-' }}</td>
                                <td>{{ $item->price }} ر.س</td>
                                <td>
                                    <span class="badge {{ $item->is_available ? 'bg-success' : 'bg-danger' }}">
                                        {{ $item->is_available ? 'متوفر' : 'غير متوفر' }}
                                    </span>
                                </td>
                                <td>
                                    <!-- زر التعديل -->
                                    <button class="btn btn-sm btn-warning edit-item" data-id="{{ $item->id }}"
                                        data-name="{{ $item->name }}" data-price="{{ $item->price }}"
                                        data-description="{{ $item->description }}"
                                        data-category="{{ $item->category_id }}">
                                        <i class="fas fa-edit"></i> تعديل
                                    </button>

                                    <!-- زر الحذف -->
                                    <form method="POST" action="{{ route('admin.menu.destroy', $item->id) }}"
                                        style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('هل أنت متأكد من حذف هذا الصنف؟')">
                                            <i class="fas fa-trash"></i> حذف
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">لا توجد أصناف</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $menuItems->links() }}
        </div>
    </div>

    <!-- Modal إضافة صنف -->
    <div class="modal fade" id="addItemModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.menu.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title"><i class="fas fa-plus"></i> إضافة صنف جديد</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>التصنيف</label>
                            <select name="category_id" class="form-control" required>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>اسم الصنف</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>الوصف</label>
                            <textarea name="description" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="mb-3">
                            <label>السعر</label>
                            <input type="number" name="price" step="0.01" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>الصورة</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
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

    <!-- Modal تعديل صنف -->
    <div class="modal fade" id="editItemModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="editForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-header bg-warning">
                        <h5 class="modal-title"><i class="fas fa-edit"></i> تعديل صنف</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="edit-id">
                        <div class="mb-3">
                            <label>التصنيف</label>
                            <select name="category_id" id="edit-category" class="form-control" required>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>اسم الصنف</label>
                            <input type="text" name="name" id="edit-name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>الوصف</label>
                            <textarea name="description" id="edit-description" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="mb-3">
                            <label>السعر</label>
                            <input type="number" name="price" id="edit-price" step="0.01" class="form-control"
                                required>
                        </div>
                        <div class="mb-3">
                            <label>صورة جديدة (اختياري)</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-warning">تحديث</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // زر التعديل
            $('.edit-item').click(function() {
                let id = $(this).data('id');
                let name = $(this).data('name');
                let price = $(this).data('price');
                let description = $(this).data('description');
                let category = $(this).data('category');

                $('#edit-id').val(id);
                $('#edit-name').val(name);
                $('#edit-price').val(price);
                $('#edit-description').val(description);
                $('#edit-category').val(category);

                $('#editForm').attr('action', '/admin/menu/' + id);
                $('#editItemModal').modal('show');
            });

            // إخفاء الرسائل بعد 3 ثواني
            setTimeout(() => $('.alert').fadeOut(500), 3000);
        });
    </script>
@endsection
