@extends('layouts.app')

@section('title', 'تتبع الطلب')

@section('content')
    <style>
        #map {
            height: 450px;
            width: 100%;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .driver-card {
            background: linear-gradient(135deg, #e67e22, #f39c12);
            color: white;
            border-radius: 15px;
            padding: 15px;
            margin-bottom: 15px;
        }

        .info-card {
            background: white;
            border-radius: 15px;
            padding: 15px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 15px;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .loading {
            text-align: center;
            padding: 50px;
        }

        .driver-location {
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }

            100% {
                transform: scale(1);
            }
        }
    </style>

    <div class="row mb-4">
        <div class="col-12 text-center">
            <h1 style="color: #e67e22;"><i class="fas fa-map-marked-alt"></i> تتبع طلبك</h1>
            <p class="text-muted">شاهد موقع المندوب في الوقت الفعلي</p>
        </div>
    </div>

    <div class="row">
        <!-- القائمة الجانبية -->
        <div class="col-lg-4">
            <div class="driver-card">
                <div class="d-flex align-items-center gap-3">
                    <i class="fas fa-motorcycle fa-3x"></i>
                    <div>
                        <h5 class="mb-0" id="driver-name">-</h5>
                        <small id="driver-status">في انتظار الطلب</small>
                    </div>
                </div>
            </div>

            <div class="info-card">
                <div class="mb-3">
                    <label class="fw-bold"><i class="fas fa-receipt"></i> اختر الطلب</label>
                    <select id="order-select" class="form-control mt-2">
                        <option value="">-- اختر رقم الطلب --</option>
                    </select>
                </div>
                <div id="order-details" style="display: none;">
                    <hr>
                    <p><i class="fas fa-hashtag"></i> <strong>رقم الطلب:</strong> <span id="order-number">-</span></p>
                    <p><i class="fas fa-tag"></i> <strong>الحالة:</strong> <span id="order-status">-</span></p>
                    <p><i class="fas fa-map-marker-alt"></i> <strong>عنوان التوصيل:</strong> <span
                            id="order-address">-</span></p>
                    <p><i class="fas fa-clock"></i> <strong>آخر تحديث:</strong> <span id="last-update">-</span></p>
                    <div class="mt-3">
                        <div class="progress">
                            <div id="status-progress" class="progress-bar bg-warning" style="width: 0%;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="info-card" id="tracking-info" style="display: none;">
                <h6><i class="fas fa-info-circle"></i> معلومات التتبع</h6>
                <hr>
                <p><i class="fas fa-map-pin"></i> <strong>خط العرض:</strong> <span id="lat">-</span></p>
                <p><i class="fas fa-map-pin"></i> <strong>خط الطول:</strong> <span id="lng">-</span></p>
                <p><i class="fas fa-clock"></i> <strong>آخر تحديث منذ:</strong> <span id="minutes-ago">-</span></p>
            </div>
        </div>

        <!-- الخريطة -->
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-warning">
                    <h5 class="mb-0"><i class="fas fa-map"></i> موقع المندوب على الخريطة</h5>
                </div>
                <div class="card-body p-0">
                    <div id="map"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        let map;
        let marker;
        let watchInterval;
        let currentOrderId = null;

        // تهيئة الخريطة
        function initMap(lat = 24.7136, lng = 46.6753) {
            map = new google.maps.Map(document.getElementById('map'), {
                center: {
                    lat: lat,
                    lng: lng
                },
                zoom: 14,
                styles: [{
                    featureType: 'poi',
                    elementType: 'labels',
                    stylers: [{
                        visibility: 'off'
                    }]
                }],
                zoomControl: true,
                mapTypeControl: false,
                streetViewControl: false,
                fullscreenControl: true
            });

            // إضافة علامة المندوب
            marker = new google.maps.Marker({
                position: {
                    lat: lat,
                    lng: lng
                },
                map: map,
                icon: {
                    url: 'https://maps.google.com/mapfiles/ms/icons/truck.png',
                    scaledSize: new google.maps.Size(40, 40)
                },
                animation: google.maps.Animation.BOUNCE
            });

            // إضافة Info Window
            const infoWindow = new google.maps.InfoWindow({
                content: '<div style="font-family: Tajawal;"><strong>🚚 المندوب</strong><br>📍 في الطريق إليك</div>'
            });
            marker.addListener('click', () => infoWindow.open(map, marker));
        }

        // تحديث موقع المندوب على الخريطة
        function updateDriverLocation(lat, lng, driverName) {
            const position = {
                lat: parseFloat(lat),
                lng: parseFloat(lng)
            };

            if (marker) {
                marker.setPosition(position);
            } else {
                marker = new google.maps.Marker({
                    position: position,
                    map: map,
                    icon: {
                        url: 'https://maps.google.com/mapfiles/ms/icons/truck.png',
                        scaledSize: new google.maps.Size(40, 40)
                    },
                    animation: google.maps.Animation.BOUNCE
                });
            }

            map.setCenter(position);
            map.setZoom(15);

            $('#lat').text(lat);
            $('#lng').text(lng);
        }

        // حساب نسبة التقدم بناءً على الحالة
        function getStatusProgress(status) {
            const progress = {
                'pending': 10,
                'confirmed': 25,
                'preparing': 40,
                'ready': 60,
                'on_delivery': 80,
                'delivered': 100,
                'cancelled': 0
            };
            return progress[status] || 0;
        }

        function getStatusBadge(status) {
            const badges = {
                'pending': '<span class="badge bg-secondary"><i class="fas fa-clock"></i> قيد الانتظار</span>',
                'confirmed': '<span class="badge bg-info"><i class="fas fa-check-circle"></i> تم التأكيد</span>',
                'preparing': '<span class="badge bg-primary"><i class="fas fa-cooking"></i> جاري التحضير</span>',
                'ready': '<span class="badge bg-success"><i class="fas fa-check"></i> جاهز للتوصيل</span>',
                'on_delivery': '<span class="badge bg-warning"><i class="fas fa-truck"></i> قيد التوصيل</span>',
                'delivered': '<span class="badge bg-success"><i class="fas fa-home"></i> تم التوصيل</span>',
                'cancelled': '<span class="badge bg-danger"><i class="fas fa-times"></i> ملغي</span>'
            };
            return badges[status] || status;
        }

        // جلب قائمة الطلبات
        $.ajax({
            url: '/api/customer/orders',
            headers: {
                'Authorization': 'Bearer ' + localStorage.getItem('token')
            },
            success: function(response) {
                if (response.success && response.data.length > 0) {
                    let options = '';
                    response.data.forEach(order => {
                        options +=
                            `<option value="${order.id}">${order.order_number} - ${order.status}</option>`;
                    });
                    $('#order-select').append(options);
                } else {
                    $('#order-select').append('<option value="">لا توجد طلبات</option>');
                }
            }
        });

        // تغيير الطلب
        $('#order-select').change(function() {
            const orderId = $(this).val();
            if (!orderId) return;

            currentOrderId = orderId;

            // إيقاف التحديث القديم
            if (watchInterval) clearInterval(watchInterval);

            // جلب معلومات الطلب والموقع
            $.ajax({
                url: `/api/tracking/order/${orderId}/location`,
                success: function(response) {
                    if (response.success && response.data) {
                        $('#order-details').show();
                        $('#tracking-info').show();
                        $('#order-number').text(orderId);
                        $('#order-status').html(getStatusBadge(response.data.order_status));
                        $('#order-address').text(response.data.address || 'غير متوفر');
                        $('#last-update').text(response.data.recorded_at ? new Date(response.data
                            .recorded_at).toLocaleTimeString('ar') : 'لا توجد تحديثات');

                        const progress = getStatusProgress(response.data.order_status);
                        $('#status-progress').css('width', progress + '%');

                        $('#driver-name').text(response.data.driver_name || 'لم يتم تعيين مندوب بعد');

                        if (response.data.latitude && response.data.longitude) {
                            if (typeof google !== 'undefined') {
                                updateDriverLocation(response.data.latitude, response.data.longitude,
                                    response.data.driver_name);
                            } else {
                                initMap(response.data.latitude, response.data.longitude);
                            }
                            $('#lat').text(response.data.latitude);
                            $('#lng').text(response.data.longitude);
                            $('#minutes-ago').text(response.data.last_update_minutes_ago < 1 ? 'الآن' :
                                `${Math.floor(response.data.last_update_minutes_ago)} دقيقة`);
                        }
                    } else {
                        if (typeof google === 'undefined') initMap();
                    }
                }
            });

            // التحديث التلقائي كل 5 ثوانٍ
            watchInterval = setInterval(() => {
                $.ajax({
                    url: `/api/tracking/order/${orderId}/location`,
                    success: function(response) {
                        if (response.success && response.data) {
                            $('#last-update').text(response.data.recorded_at ? new Date(response
                                .data.recorded_at).toLocaleTimeString('ar') : '-');
                            $('#minutes-ago').text(response.data.last_update_minutes_ago < 1 ?
                                'الآن' :
                                `${Math.floor(response.data.last_update_minutes_ago)} دقيقة`
                                );

                            if (response.data.latitude && response.data.longitude) {
                                updateDriverLocation(response.data.latitude, response.data
                                    .longitude, response.data.driver_name);
                            }
                            $('#order-status').html(getStatusBadge(response.data.order_status));
                            $('#status-progress').css('width', getStatusProgress(response.data
                                .order_status) + '%');
                        }
                    }
                });
            }, 5000);
        });

        // تهيئة الخريطة
        setTimeout(() => {
            if (typeof google === 'undefined') {
                initMap();
            }
        }, 500);
    </script>

    <script
        src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&callback=initMap&language=ar&region=SA"
        async defer></script>
@endsection
