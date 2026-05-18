@extends('layouts.app')

@section('title', 'طلباتي')

@section('content')
    <style>
        .order-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border-radius: 15px;
            overflow: hidden;
        }

        .order-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .track-btn {
            background: #e67e22;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 25px;
            transition: 0.3s;
        }

        .track-btn:hover {
            background: #d35400;
            transform: scale(1.05);
        }

        .order-map {
            height: 180px;
            border-radius: 10px;
            margin: 10px 0;
        }
    </style>

    <div class="row">
        <div class="col-12">
            <h1 class="text-center mb-4" style="color: #e67e22;">
                <i class="fas fa-truck"></i> طلباتي
            </h1>
            <p class="text-center text-muted">مرحباً {{ Auth::user()->name }}، إليك جميع طلباتك</p>
        </div>
    </div>

    <div id="orders-list" class="row">
        <div class="col-12 text-center py-5">
            <div class="spinner-border text-warning" role="status"></div>
            <p class="mt-2">جاري تحميل الطلبات...</p>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&language=ar"></script>

    <script>
        // دالة عرض حالة الطلب
        function getStatusBadge(status) {
            const badges = {
                'pending': '<span class="badge bg-secondary"><i class="fas fa-clock"></i> قيد الانتظار</span>',
                'confirmed': '<span class="badge bg-info"><i class="fas fa-check-circle"></i> تم التأكيد</span>',
                'preparing': '<span class="badge bg-primary"><i class="fas fa-cooking"></i> جاري التحضير</span>',
                'ready': '<span class="badge bg-success"><i class="fas fa-check"></i> جاهز للتوصيل</span>',
                'on_delivery': '<span class="badge bg-warning text-dark"><i class="fas fa-truck"></i> قيد التوصيل</span>',
                'delivered': '<span class="badge bg-success"><i class="fas fa-home"></i> تم التوصيل</span>',
                'cancelled': '<span class="badge bg-danger"><i class="fas fa-times"></i> ملغي</span>'
            };
            return badges[status] || '<span class="badge bg-secondary">' + status + '</span>';
        }

        // دالة عرض الخريطة لطلب معين
        function initOrderMap(orderId, vendorLat, vendorLng, customerLat, customerLng, driverLat, driverLng) {
            const mapElement = document.getElementById(`map-${orderId}`);
            if (!mapElement) return;

            const map = new google.maps.Map(mapElement, {
                center: {
                    lat: parseFloat(customerLat || 24.7136),
                    lng: parseFloat(customerLng || 46.6753)
                },
                zoom: 12,
                zoomControl: true,
                mapTypeControl: false,
                streetViewControl: false
            });

            // إضافة علامة المطعم
            if (vendorLat && vendorLng) {
                new google.maps.Marker({
                    position: {
                        lat: parseFloat(vendorLat),
                        lng: parseFloat(vendorLng)
                    },
                    map: map,
                    icon: {
                        url: 'https://maps.google.com/mapfiles/ms/icons/restaurant.png',
                        scaledSize: new google.maps.Size(35, 35)
                    },
                    title: 'المطعم'
                });
            }

            // إضافة علامة العميل
            new google.maps.Marker({
                position: {
                    lat: parseFloat(customerLat || 24.7136),
                    lng: parseFloat(customerLng || 46.6753)
                },
                map: map,
                icon: {
                    url: 'https://maps.google.com/mapfiles/ms/icons/home.png',
                    scaledSize: new google.maps.Size(35, 35)
                },
                title: 'موقع التوصيل'
            });

            // إضافة علامة المندوب إذا كان في الطريق
            if (driverLat && driverLng) {
                new google.maps.Marker({
                    position: {
                        lat: parseFloat(driverLat),
                        lng: parseFloat(driverLng)
                    },
                    map: map,
                    icon: {
                        url: 'https://maps.google.com/mapfiles/ms/icons/truck.png',
                        scaledSize: new google.maps.Size(40, 40)
                    },
                    title: 'المندوب',
                    animation: google.maps.Animation.BOUNCE
                });
            }
        }

        // جلب الطلبات
        $.ajax({
            url: '/api/customer/orders',
            headers: {
                'Authorization': 'Bearer ' + localStorage.getItem('token')
            },
            success: function(response) {
                if (response.success && response.data.length > 0) {
                    let html = '';
                    response.data.forEach(order => {
                        const subtotal = order.subtotal || 0;
                        const paidAmount = order.paid_amount || 0;
                        const remainingAmount = order.total - paidAmount;

                        html += `
                    <div class="col-md-6 mb-4">
                        <div class="card shadow order-card">
                            <div class="card-header" style="background: linear-gradient(135deg, #2c3e50, #1a252f); color: white;">
                                <div class="d-flex justify-content-between align-items-center flex-wrap">
                                    <span><i class="fas fa-receipt"></i> ${order.order_number}</span>
                                    ${getStatusBadge(order.status)}
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- معلومات المطعم -->
                                <div class="mb-3">
                                    <p><i class="fas fa-store text-warning"></i> <strong>المطعم:</strong> ${order.vendor_name || 'مطعمي'}</p>
                                    <p><i class="fas fa-map-marker-alt text-danger"></i> <strong>موقع التوصيل:</strong> ${order.address || 'غير محدد'}</p>
                                    <p><i class="fas fa-phone text-success"></i> <strong>رقم الجوال:</strong> ${order.phone || '-'}</p>
                                </div>

                                <!-- المبلغ المتبقي -->
                                <div class="alert alert-warning text-center py-2">
                                    <i class="fas fa-money-bill-wave"></i> <strong>المبلغ المتبقي:</strong>
                                    <span style="color: #e67e22; font-size: 18px;">${remainingAmount.toFixed(2)} ر.س</span>
                                </div>

                                <!-- المنتجات -->
                                <hr>
                                <h6><i class="fas fa-shopping-bag"></i> المنتجات:</h6>
                                <ul class="list-unstyled small">
                                    ${order.items ? order.items.map(item => `
                                            <li class="py-1">• ${item.menu_item?.name || 'منتج'} x${item.quantity} = ${(item.price * item.quantity).toFixed(2)} ر.س</li>
                                        `).join('') : '<li class="text-muted">لا توجد منتجات</li>'}
                                </ul>
                                <hr>

                                <!-- الإجمالي -->
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>الإجمالي الكلي:</strong>
                                    <strong style="color: #e67e22; font-size: 18px;">${order.total} ر.س</strong>
                                </div>

                                <!-- أزرار الإجراءات -->
                                <div class="mt-3 d-flex gap-2 flex-wrap">
                                    ${order.status == 'pending' || order.status == 'confirmed' ?
                                        `<button class="btn btn-danger btn-sm cancel-order" data-id="${order.id}">
                                                <i class="fas fa-ban"></i> إلغاء الطلب
                                            </button>` : ''}

                                    ${order.status == 'on_delivery' ?
                                        `<button class="btn btn-info btn-sm track-order-btn" data-id="${order.id}" data-vendor-lat="${order.vendor_latitude || ''}" data-vendor-lng="${order.vendor_longitude || ''}" data-customer-lat="${order.customer_latitude || ''}" data-customer-lng="${order.customer_longitude || ''}" data-driver-lat="${order.driver_latitude || ''}" data-driver-lng="${order.driver_longitude || ''}">
                                                <i class="fas fa-map-marked-alt"></i> تتبع المندوب على الخريطة
                                            </button>` : ''}
                                </div>

                                <!-- الخريطة (تظهر عند الضغط على تتبع) -->
                                <div id="map-${order.id}" class="order-map" style="display: none;"></div>
                            </div>
                        </div>
                    </div>
                `;
                    });
                    $('#orders-list').html(html);
                } else {
                    $('#orders-list').html(`
                <div class="col-12 text-center">
                    <div class="alert alert-info">
                        <i class="fas fa-inbox fa-3x d-block mb-3"></i>
                        لا توجد طلبات حتى الآن
                        <br>
                        <a href="/menu" class="btn btn-warning mt-3">🛒 ابدأ الطلب الآن</a>
                    </div>
                </div>
            `);
                }
            },
            error: function(xhr) {
                console.error(xhr);
                $('#orders-list').html(`
            <div class="col-12 text-center">
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i> حدث خطأ في جلب الطلبات
                    <br>
                    <small class="text-muted">يرجى تحديث الصفحة أو تسجيل الدخول مرة أخرى</small>
                </div>
            </div>
        `);
            }
        });

        // إلغاء الطلب
        $(document).on('click', '.cancel-order', function() {
            let orderId = $(this).data('id');
            Swal.fire({
                title: 'هل أنت متأكد؟',
                text: 'لا يمكنك التراجع عن هذا الإجراء!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'نعم، إلغاء الطلب',
                cancelButtonText: 'تراجع'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/api/customer/orders/${orderId}/cancel`,
                        type: 'PUT',
                        headers: {
                            'Authorization': 'Bearer ' + localStorage.getItem('token')
                        },
                        success: function() {
                            Swal.fire('تم الإلغاء!', 'تم إلغاء الطلب بنجاح', 'success');
                            location.reload();
                        },
                        error: function() {
                            Swal.fire('خطأ!', 'لا يمكن إلغاء هذا الطلب', 'error');
                        }
                    });
                }
            });
        });

        // تتبع المندوب على الخريطة
        $(document).on('click', '.track-order-btn', function() {
            const orderId = $(this).data('id');
            const vendorLat = $(this).data('vendor-lat');
            const vendorLng = $(this).data('vendor-lng');
            const customerLat = $(this).data('customer-lat');
            const customerLng = $(this).data('customer-lng');
            const driverLat = $(this).data('driver-lat');
            const driverLng = $(this).data('driver-lng');

            const mapDiv = $(`#map-${orderId}`);

            if (mapDiv.is(':visible')) {
                mapDiv.hide();
                $(this).html('<i class="fas fa-map-marked-alt"></i> تتبع المندوب على الخريطة');
            } else {
                mapDiv.show();
                $(this).html('<i class="fas fa-times"></i> إخفاء الخريطة');

                // تهيئة الخريطة
                initOrderMap(orderId, vendorLat, vendorLng, customerLat, customerLng, driverLat, driverLng);

                // تحديث موقع المندوب كل 10 ثوانٍ
                const interval = setInterval(() => {
                    $.ajax({
                        url: `/api/tracking/order/${orderId}/location`,
                        headers: {
                            'Authorization': 'Bearer ' + localStorage.getItem('token')
                        },
                        success: function(response) {
                            if (response.success && response.data && response.data.latitude) {
                                initOrderMap(orderId, vendorLat, vendorLng, customerLat,
                                    customerLng, response.data.latitude, response.data
                                    .longitude);
                            }
                        }
                    });
                }, 10000);

                // حفظ interval للإيقاف لاحقاً
                mapDiv.data('interval', interval);
            }
        });

        // إضافة SweetAlert
        const Swal = {
            fire: function(options) {
                alert(options.title + '\n' + (options.text || options.html));
                if (options.confirmButtonText === 'نعم، إلغاء الطلب' && options.result) {
                    options.then({
                        isConfirmed: true
                    });
                }
            }
        };
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection
