@extends('layouts.app')

@section('title', 'قائمة الطعام')

@section('content')
    <style>
        :root {
            --primary: #e67e22;
            --primary-dark: #d35400;
            --secondary: #2c3e50;
            --light: #f8f9fa;
            --dark: #1a252f;
        }

        /* قسم التصنيفات */
        .category-tab {
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: 50px;
            padding: 12px 28px;
            margin: 5px;
            border: 2px solid var(--primary);
            background: white;
            color: var(--primary);
            font-weight: 600;
            font-size: 1rem;
            position: relative;
            overflow: hidden;
        }

        .category-tab::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: 0.5s;
        }

        .category-tab:hover::before {
            left: 100%;
        }

        .category-tab.active,
        .category-tab:hover {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(230, 126, 34, 0.3);
        }

        /* بطاقات الطعام */
        .menu-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border-radius: 20px;
            overflow: hidden;
            cursor: pointer;
            border: none;
            background: white;
        }

        .menu-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .menu-img {
            height: 200px;
            background: linear-gradient(135deg, #fff5e8, #ffe4cc);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .menu-card:hover .menu-img {
            background: linear-gradient(135deg, #ffe4cc, #ffd4b3);
        }

        .menu-img i {
            transition: transform 0.3s;
        }

        .menu-card:hover .menu-img i {
            transform: scale(1.1);
        }

        .price-tag {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 5px 12px;
            border-radius: 25px;
            font-size: 0.9rem;
            display: inline-block;
        }

        /* السلة */
        .cart-sidebar {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            position: sticky;
            top: 100px;
        }

        .cart-header {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 15px 20px;
        }

        .cart-item {
            border-bottom: 1px solid #eee;
            padding: 15px 0;
            transition: all 0.3s;
        }

        .cart-item:hover {
            background: #fffaf5;
            transform: translateX(-5px);
        }

        .qty-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: none;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            font-weight: bold;
            transition: 0.3s;
        }

        .qty-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 5px 15px rgba(230, 126, 34, 0.4);
        }

        .remove-btn {
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 5px 12px;
            transition: 0.3s;
        }

        .remove-btn:hover {
            background: #c0392b;
            transform: scale(1.05);
        }

        /* الفاتورة */
        .invoice-modern {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 20px;
            padding: 25px;
            position: sticky;
            top: 100px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .invoice-header {
            border-bottom: 2px dashed var(--primary);
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .total-amount {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border-radius: 15px;
            padding: 15px;
            margin-top: 20px;
        }

        .btn-order-now {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            padding: 14px;
            font-size: 1.1rem;
            font-weight: bold;
            border-radius: 50px;
            transition: all 0.3s;
            color: white;
            width: 100%;
        }

        .btn-order-now:hover {
            transform: scale(1.02);
            box-shadow: 0 10px 25px rgba(230, 126, 34, 0.4);
        }

        .btn-order-now:disabled {
            background: #95a5a6;
            transform: none;
        }

        /* إشعارات */
        @keyframes slideInDown {
            from {
                transform: translate(-50%, -100%);
                opacity: 0;
            }

            to {
                transform: translate(-50%, 0);
                opacity: 1;
            }
        }

        @keyframes fadeOut {
            to {
                opacity: 0;
                transform: translateY(-20px);
            }
        }

        .cart-notification {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1100;
            animation: slideInDown 0.3s ease;
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            font-weight: bold;
        }

        .cart-notification.fade-out {
            animation: fadeOut 0.5s ease forwards;
        }

        /* أزرار الإضافة */
        .add-to-cart {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            transition: all 0.3s;
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
        }

        .add-to-cart:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(230, 126, 34, 0.4);
        }

        /* أنيميشن ظهور العناصر */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .menu-item-card {
            animation: fadeInUp 0.6s ease forwards;
        }
    </style>

    <div class="container-fluid px-4">
        <!-- الهيدر -->
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h1 style="color: var(--primary); font-size: 3.5rem; font-weight: 800;">
                    <i class="fas fa-utensils"></i> قائمة الطعام
                </h1>
                <p class="text-muted fs-5">ألذ الأكلات - أسرع توصيل</p>
                <div class="d-flex justify-content-center mt-3">
                    <div class="bg-warning rounded-pill px-4 py-2">
                        <i class="fas fa-truck"></i> توصيل مجاني للطلبات فوق 100 ر.س
                    </div>
                </div>
            </div>
        </div>

        <!-- أقسام الموردين (المطاعم) -->
        @if (isset($vendors) && $vendors->count() > 0)
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <button class="vendor-tab active btn btn-warning" data-vendor="all">
                            <i class="fas fa-store"></i> جميع المطاعم
                        </button>
                        @foreach ($vendors as $vendor)
                            <button class="vendor-tab btn btn-outline-warning" data-vendor="{{ $vendor->id }}">
                                <i class="fas fa-store"></i> {{ $vendor->name }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <!-- أقسام الوجبات -->
        <div class="row mb-5">
            <div class="col-12 text-center">
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <button class="category-tab active" data-meal-type="all">
                        <i class="fas fa-star"></i> الكل
                    </button>
                    <button class="category-tab" data-meal-type="breakfast">
                        <i class="fas fa-sun"></i> فطور
                    </button>
                    <button class="category-tab" data-meal-type="lunch">
                        <i class="fas fa-utensils"></i> غداء
                    </button>
                    <button class="category-tab" data-meal-type="dinner">
                        <i class="fas fa-moon"></i> عشاء
                    </button>
                </div>
            </div>
        </div>

        <!-- المحتوى الرئيسي: قائمة الطعام + سلة جانبية -->
        <div class="row g-4">
            <!-- القائمة -->
            <div class="col-lg-8">
                <div class="row" id="menu-container">
                    @php
                        $mealTypes = ['breakfast', 'lunch', 'dinner'];
                        $mealTypeIndex = 0;
                    @endphp
                    @foreach ($menuItems as $item)
                        @php
                            $mealType = $mealTypes[$mealTypeIndex % 3];
                            $mealTypeIndex++;
                        @endphp
                        <div class="col-md-6 col-xl-4 mb-4 menu-item-card" data-meal-type="{{ $mealType }}"
                            data-vendor="{{ $item->vendor_id ?? '' }}">
                            <div class="card menu-card h-100 shadow-sm">
                                <div class="menu-img text-center">
                                    @if ($item->image)
                                        <img src="{{ asset($item->image) }}"
                                            style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        <i class="fas fa-pizza-slice" style="font-size: 85px; color: var(--primary);"></i>
                                    @endif
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title fw-bold">{{ $item->name }}</h5>
                                    <p class="card-text text-muted small">{{ Str::limit($item->description, 60) }}</p>

                                    @if ($item->vendor)
                                        <p class="text-warning small mb-2">
                                            <i class="fas fa-store"></i> {{ $item->vendor->name }}
                                        </p>
                                    @endif

                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div>
                                            @if ($item->discount_price)
                                                <span
                                                    class="text-muted text-decoration-line-through small">{{ number_format($item->price, 2) }}
                                                    ر.س</span>
                                                <span class="fs-4 fw-bold"
                                                    style="color: var(--primary);">{{ number_format($item->discount_price, 2) }}
                                                    ر.س</span>
                                            @else
                                                <span class="fs-4 fw-bold"
                                                    style="color: var(--primary);">{{ number_format($item->price, 2) }}
                                                    ر.س</span>
                                            @endif
                                        </div>
                                        <div class="d-flex gap-2 align-items-center">
                                            <input type="number" id="qty-{{ $item->id }}"
                                                class="form-control form-control-sm text-center" value="1"
                                                min="1" style="width: 65px; border-radius: 10px;">
                                            <button class="btn add-to-cart" data-id="{{ $item->id }}"
                                                data-name="{{ $item->name }}"
                                                data-price="{{ $item->discount_price ?? $item->price }}">
                                                <i class="fas fa-cart-plus fa-lg"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- السلة والفاتورة الجانبية -->
            <div class="col-lg-4">
                <!-- سلة المشتريات -->
                <div class="cart-sidebar mb-4">
                    <div class="cart-header">
                        <h4 class="mb-0"><i class="fas fa-shopping-cart"></i> سلة المشتريات</h4>
                    </div>
                    <div class="p-3" id="cart-container" style="max-height: 350px; overflow-y: auto;">
                        <div id="cart-items-list">
                            <div class="text-center text-muted py-5">
                                <i class="fas fa-cart-shopping fa-3x mb-3"></i>
                                <p>السلة فارغة</p>
                                <small>أضف بعض الأطباق من القائمة</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- الفاتورة -->
                <div class="invoice-modern">
                    <div class="invoice-header text-center">
                        <i class="fas fa-receipt fa-2x" style="color: var(--primary);"></i>
                        <h4 class="mt-2" style="color: var(--secondary);">الفاتورة</h4>
                    </div>
                    <div id="invoice-items" style="max-height: 200px; overflow-y: auto;">
                        <p class="text-muted text-center py-3">لا توجد عناصر</p>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>المجموع الفرعي:</span>
                        <strong id="invoice-subtotal">0.00 ر.س</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span><i class="fas fa-truck"></i> رسوم التوصيل:</span>
                        <strong>5.00 ر.س</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span><i class="fas fa-percent"></i> ضريبة 15%:</span>
                        <strong id="invoice-tax">0.00 ر.س</strong>
                    </div>
                    <div class="total-amount">
                        <div class="d-flex justify-content-between">
                            <span class="fs-5">الإجمالي النهائي:</span>
                            <strong class="fs-4" id="invoice-total">0.00 ر.س</strong>
                        </div>
                    </div>
                    <button id="checkout-btn" class="btn-order-now mt-4" disabled>
                        <i class="fas fa-credit-card"></i> شراء الآن
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // تهيئة السلة
        let cart = JSON.parse(localStorage.getItem('cart')) || [];

        // حفظ السلة وتحديث الواجهة
        function saveCart() {
            localStorage.setItem('cart', JSON.stringify(cart));
            displayCart();
            displayInvoice();
        }

        // عرض السلة الجانبية
        function displayCart() {
            if (cart.length === 0) {
                $('#cart-items-list').html(`
                <div class="text-center text-muted py-5">
                    <i class="fas fa-cart-shopping fa-3x mb-3"></i>
                    <p>السلة فارغة</p>
                    <small>أضف بعض الأطباق من القائمة</small>
                </div>
            `);
                $('#checkout-btn').prop('disabled', true);
                return;
            }

            let html = '';
            cart.forEach((item, index) => {
                let itemTotal = item.price * item.quantity;
                html += `
                <div class="cart-item">
                    <div class="row align-items-center">
                        <div class="col-6">
                            <strong class="text-dark">${item.name}</strong>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center justify-content-end gap-2">
                                <button class="qty-btn dec-qty" data-index="${index}">-</button>
                                <span class="fw-bold mx-1" style="min-width: 30px; text-align: center;">${item.quantity}</span>
                                <button class="qty-btn inc-qty" data-index="${index}">+</button>
                                <button class="remove-btn ms-2" data-index="${index}">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-12 text-end text-muted small">
                            ${item.price} ر.س × ${item.quantity} = <strong class="text-dark">${itemTotal} ر.س</strong>
                        </div>
                    </div>
                </div>
            `;
            });
            $('#cart-items-list').html(html);
            $('#checkout-btn').prop('disabled', false);
        }

        // عرض الفاتورة
        function displayInvoice() {
            if (cart.length === 0) {
                $('#invoice-items').html('<p class="text-muted text-center py-3">لا توجد عناصر</p>');
                $('#invoice-subtotal').text('0.00 ر.س');
                $('#invoice-tax').text('0.00 ر.س');
                $('#invoice-total').text('0.00 ر.س');
                return;
            }

            let html = '';
            let subtotal = 0;

            cart.forEach((item) => {
                let itemTotal = item.price * item.quantity;
                subtotal += itemTotal;
                html += `
                <div class="d-flex justify-content-between mb-2" style="font-size: 14px;">
                    <span>${item.name} <span class="text-muted">×${item.quantity}</span></span>
                    <span class="fw-bold">${itemTotal} ر.س</span>
                </div>
            `;
            });

            let tax = subtotal * 0.15;
            let total = subtotal + 5 + tax;

            $('#invoice-items').html(html);
            $('#invoice-subtotal').text(subtotal.toFixed(2) + ' ر.س');
            $('#invoice-tax').text(tax.toFixed(2) + ' ر.س');
            $('#invoice-total').text(total.toFixed(2) + ' ر.س');
        }

        // إظهار إشعار
        function showNotification(message, isError = false) {
            let bgColor = isError ? 'linear-gradient(135deg, #e74c3c, #c0392b)' :
                'linear-gradient(135deg, #28a745, #20c997)';
            let notification = $(`
            <div class="cart-notification" style="background: ${bgColor};">
                <i class="fas ${isError ? 'fa-exclamation-triangle' : 'fa-check-circle'}"></i> ${message}
            </div>
        `);
            $('body').append(notification);
            setTimeout(() => {
                notification.addClass('fade-out');
                setTimeout(() => notification.remove(), 500);
            }, 2000);
        }

        // ========== الأحداث ==========
        $(document).ready(function() {
            displayCart();
            displayInvoice();

            // إضافة إلى السلة
            $('.add-to-cart').click(function() {
                let id = $(this).data('id');
                let name = $(this).data('name');
                let price = $(this).data('price');
                let qty = parseInt($('#qty-' + id).val());

                let existing = cart.find(item => item.id == id);
                if (existing) {
                    existing.quantity += qty;
                } else {
                    cart.push({
                        id: id,
                        name: name,
                        price: price,
                        quantity: qty
                    });
                }

                saveCart();
                showNotification(`تم إضافة ${name} إلى السلة`);
            });

            // زيادة الكمية
            $(document).on('click', '.inc-qty', function() {
                let index = $(this).data('index');
                cart[index].quantity++;
                saveCart();
            });

            // إنقاص الكمية
            $(document).on('click', '.dec-qty', function() {
                let index = $(this).data('index');
                if (cart[index].quantity > 1) {
                    cart[index].quantity--;
                    saveCart();
                } else {
                    if (confirm('هل تريد حذف هذا العنصر من السلة؟')) {
                        cart.splice(index, 1);
                        saveCart();
                    }
                }
            });

            // حذف عنصر
            $(document).on('click', '.remove-btn', function() {
                let index = $(this).data('index');
                if (confirm('هل تريد حذف هذا العنصر من السلة؟')) {
                    cart.splice(index, 1);
                    saveCart();
                }
            });

            // تصفية الأقسام (فطور، غداء، عشاء)
            $('.category-tab').click(function() {
                $('.category-tab').removeClass('active');
                $(this).addClass('active');

                let mealType = $(this).data('meal-type');

                if (mealType == 'all') {
                    $('.menu-item-card').fadeIn();
                } else {
                    $('.menu-item-card').hide();
                    $(`.menu-item-card[data-meal-type="${mealType}"]`).fadeIn();
                }
            });

            // تصفية حسب المورد (المطعم)
            $('.vendor-tab').click(function() {
                $('.vendor-tab').removeClass('active btn-warning').addClass('btn-outline-warning');
                $(this).removeClass('btn-outline-warning').addClass('active btn-warning');

                let vendorId = $(this).data('vendor');
                if (vendorId == 'all') {
                    $('.menu-item-card').fadeIn();
                } else {
                    $('.menu-item-card').hide();
                    $(`.menu-item-card[data-vendor="${vendorId}"]`).fadeIn();
                }
            });

            // زر الشراء
            $('#checkout-btn').click(function() {
                if (cart.length > 0) {
                    window.location.href = '/checkout';
                } else {
                    showNotification('السلة فارغة! أضف بعض الأطباق أولاً', true);
                }
            });
        });
    </script>
@endsection
