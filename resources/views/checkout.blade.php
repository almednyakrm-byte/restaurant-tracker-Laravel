@extends('layouts.app')

@section('title', 'تأكيد الطلب')

@section('content')
    <style>
        .order-summary {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 20px;
            padding: 25px;
        }

        .order-item {
            border-bottom: 1px solid #dee2e6;
            padding: 12px 0;
        }

        .total-box {
            background: #e67e22;
            color: white;
            border-radius: 15px;
            padding: 20px;
            margin-top: 20px;
        }

        .form-control:focus {
            border-color: #e67e22;
            box-shadow: 0 0 0 0.2rem rgba(230, 126, 34, 0.25);
        }

        .btn-order {
            background: linear-gradient(135deg, #e67e22, #f39c12);
            border: none;
            padding: 15px;
            font-size: 18px;
            font-weight: bold;
            border-radius: 50px;
            transition: transform 0.3s;
        }

        .btn-order:hover {
            transform: scale(1.02);
            background: linear-gradient(135deg, #d35400, #e67e22);
        }

        .payment-method {
            border: 2px solid #dee2e6;
            border-radius: 15px;
            padding: 15px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .payment-method.selected {
            border-color: #e67e22;
            background: #fff3e0;
        }

        .payment-method:hover {
            border-color: #e67e22;
        }
    </style>

    <div class="row">
        <div class="col-12 text-center mb-4">
            <h1 style="color: #e67e22;">
                <i class="fas fa-clipboard-list"></i> تأكيد الطلب
            </h1>
            <p class="text-muted">راجع طلبك وأكمل عملية الشراء</p>
        </div>
    </div>

    <div class="row">
        <!-- معلومات التوصيل -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header bg-warning">
                    <h5 class="mb-0"><i class="fas fa-truck"></i> معلومات التوصيل</h5>
                </div>
                <div class="card-body">
                    <form id="order-form">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label"><i class="fas fa-user"></i> الاسم الكامل</label>
                            <input type="text" class="form-control" id="customer-name" value="{{ Auth::user()->name }}"
                                readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><i class="fas fa-map-marker-alt"></i> عنوان التوصيل *</label>
                            <input type="text" class="form-control" id="address" required
                                placeholder="أدخل عنوانك بالكامل" value="{{ Auth::user()->address ?? '' }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><i class="fas fa-phone"></i> رقم الهاتف *</label>
                            <input type="tel" class="form-control" id="phone" required placeholder="05xxxxxxxx"
                                value="{{ Auth::user()->phone ?? '' }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><i class="fas fa-sticky-note"></i> ملاحظات إضافية</label>
                            <textarea class="form-control" id="notes" rows="3" placeholder="أي ملاحظات تريد إضافتها..."></textarea>
                        </div>
                    </form>
                </div>
            </div>

            <!-- طريقة الدفع -->
            <div class="card shadow mt-4">
                <div class="card-header bg-warning">
                    <h5 class="mb-0"><i class="fas fa-credit-card"></i> طريقة الدفع</h5>
                </div>
                <div class="card-body">
                    <div class="payment-method selected" data-method="cash">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment" id="cash" value="cash"
                                checked>
                            <label class="form-check-label" for="cash">
                                <i class="fas fa-money-bill-wave"></i> الدفع عند الاستلام
                            </label>
                        </div>
                    </div>
                    <div class="payment-method" data-method="card">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment" id="card" value="card">
                            <label class="form-check-label" for="card">
                                <i class="fab fa-cc-visa"></i> بطاقة ائتمان
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ملخص الطلب والفاتورة -->
        <div class="col-lg-6 mb-4">
            <div class="order-summary">
                <h4 class="text-center mb-3" style="color: #e67e22;">
                    <i class="fas fa-receipt"></i> فاتورة الطلب
                </h4>

                <div id="order-items-list" style="max-height: 300px; overflow-y: auto;">
                    <!-- سيتم تعبئتها بواسطة JavaScript -->
                </div>

                <hr>

                <div class="d-flex justify-content-between mb-2">
                    <strong>المجموع الفرعي:</strong>
                    <span id="summary-subtotal">0.00 ر.س</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <strong><i class="fas fa-truck"></i> رسوم التوصيل:</strong>
                    <span>5.00 ر.س</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <strong><i class="fas fa-percent"></i> ضريبة القيمة المضافة (15%):</strong>
                    <span id="summary-tax">0.00 ر.س</span>
                </div>

                <div class="total-box">
                    <div class="d-flex justify-content-between">
                        <h4 class="mb-0">الإجمالي النهائي:</h4>
                        <h3 class="mb-0" id="summary-total">0.00 ر.س</h3>
                    </div>
                </div>

                <button id="confirm-order-btn" class="btn btn-order w-100 mt-4">
                    <i class="fas fa-check-circle"></i> تأكيد الطلب والدفع
                </button>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // جلب السلة من localStorage
        let cart = JSON.parse(localStorage.getItem('cart')) || [];

        // عرض ملخص الطلب
        function displayOrderSummary() {
            if (cart.length === 0) {
                window.location.href = '/menu';
                return;
            }

            let html = '';
            let subtotal = 0;

            cart.forEach((item, index) => {
                let itemTotal = item.price * item.quantity;
                subtotal += itemTotal;
                html += `
            <div class="order-item">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>${item.name}</strong>
                        <br>
                        <small class="text-muted">الكمية: ${item.quantity}</small>
                    </div>
                    <div class="text-end">
                        <div>${item.price} ر.س</div>
                        <small class="text-muted">الإجمالي: ${itemTotal} ر.س</small>
                    </div>
                </div>
            </div>
        `;
            });

            let tax = subtotal * 0.15;
            let total = subtotal + 5 + tax;

            $('#order-items-list').html(html || '<p class="text-center">لا توجد عناصر</p>');
            $('#summary-subtotal').text(subtotal.toFixed(2) + ' ر.س');
            $('#summary-tax').text(tax.toFixed(2) + ' ر.س');
            $('#summary-total').text(total.toFixed(2) + ' ر.س');
        }

        // اختيار طريقة الدفع
        $('.payment-method').click(function() {
            $('.payment-method').removeClass('selected');
            $(this).addClass('selected');
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        // تأكيد الطلب
        $('#confirm-order-btn').click(function() {
            let address = $('#address').val();
            let phone = $('#phone').val();

            if (!address) {
                alert('❌ يرجى إدخال عنوان التوصيل');
                $('#address').focus();
                return;
            }

            if (!phone) {
                alert('❌ يرجى إدخال رقم الهاتف');
                $('#phone').focus();
                return;
            }

            if (cart.length === 0) {
                alert('❌ السلة فارغة! أضف بعض الأطباق أولاً.');
                return;
            }
            success: function(response) {
                if (response.success) {
                    localStorage.removeItem('cart');

                    // عرض صفحة النجاح مع موقع العميل
                    Swal.fire({
                        icon: 'success',
                        title: 'تم تأكيد الطلب!',
                        html: `
                <strong>رقم الطلب:</strong> ${response.data.order_number}<br>
                <strong>المطعم:</strong> ${response.data.vendor_name}<br>
                <strong>المبلغ المتبقي:</strong> ${response.data.total} ر.س<br>
                <strong>طريقة الدفع:</strong> دفع عند الاستلام<br>
                <hr>
                <div id="order-map" style="height: 200px; margin-top: 10px;"></div>
            `,
                        confirmButtonColor: '#e67e22',
                        confirmButtonText: 'عرض طلباتي',
                        didOpen: () => {
                            // عرض موقع العميل على الخريطة
                            initOrderMap(response.data.latitude, response.data.longitude, response
                                .data.vendor_latitude, response.data.vendor_longitude);
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = '/orders';
                        }
                    });
                }
            }

            function initOrderMap(customerLat, customerLng, vendorLat, vendorLng) {
                // رسم خريطة تظهر موقع العميل والمطعم
            }

            // إظهار مؤشر التحميل
            let btn = $(this);
            let originalText = btn.html();
            btn.html('<i class="fas fa-spinner fa-spin"></i> جاري معالجة الطلب...').prop('disabled', true);

            // تحضير البيانات
            let items = cart.map(item => ({
                menu_item_id: item.id,
                quantity: item.quantity
            }));

            // إرسال الطلب إلى API
            $.ajax({
                url: '/api/customer/orders',
                type: 'POST',
                headers: {
                    'Authorization': 'Bearer ' + localStorage.getItem('token'),
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                contentType: 'application/json',
                data: JSON.stringify({
                    items: items,
                    address: address,
                    phone: phone,
                    notes: $('#notes').val()
                }),
                success: function(response) {
                    if (response.success) {
                        // مسح السلة
                        localStorage.removeItem('cart');

                        // عرض رسالة نجاح
                        Swal.fire({
                            icon: 'success',
                            title: 'تم تأكيد الطلب!',
                            html: `
                        <strong>رقم الطلب:</strong> ${response.data.order_number}<br>
                        <strong>الإجمالي:</strong> ${response.data.total} ر.س<br>
                        <strong>حالة الطلب:</strong> قيد الانتظار
                    `,
                            confirmButtonColor: '#e67e22',
                            confirmButtonText: 'عرض طلباتي'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = '/orders';
                            }
                        });
                    }
                },
                error: function(xhr) {
                    let errorMsg = 'حدث خطأ أثناء تأكيد الطلب';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ!',
                        text: errorMsg,
                        confirmButtonColor: '#e67e22'
                    });
                },
                complete: function() {
                    btn.html(originalText).prop('disabled', false);
                }
            });
        });

        // إضافة SweetAlert للتأكيد
        const Swal = {
            fire: function(options) {
                alert(options.title + '\n' + (options.html || options.text));
                if (options.icon === 'success' && options.then) {
                    options.then({
                        isConfirmed: true
                    });
                }
            }
        };

        // تحميل البيانات
        $(document).ready(function() {
            displayOrderSummary();
        });
    </script>

    <!-- تضمين SweetAlert الحقيقي -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection
