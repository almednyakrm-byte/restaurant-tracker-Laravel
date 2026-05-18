@extends('driver.layouts.app')

@section('title', 'تفاصيل الطلب')

@section('content')
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card shadow">
                <div class="card-header bg-warning">
                    <h5 class="mb-0"><i class="fas fa-receipt"></i> تفاصيل الطلب #{{ $order->order_number }}</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="fas fa-user"></i> معلومات العميل</h6>
                            <p><strong>الاسم:</strong> {{ $order->user->name }}</p>
                            <p><strong>الهاتف:</strong> {{ $order->phone }}</p>
                            <p><strong>العنوان:</strong> {{ $order->address }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="fas fa-info-circle"></i> معلومات الطلب</h6>
                            <p><strong>الحالة:</strong> {{ $order->status }}</p>
                            <p><strong>تاريخ الطلب:</strong> {{ $order->created_at->format('Y-m-d H:i') }}</p>
                            @if ($order->status == 'delivered')
                                <p><strong>تاريخ التسليم:</strong> {{ $order->delivered_at->format('Y-m-d H:i') }}</p>
                            @endif
                        </div>
                    </div>

                    <h6 class="mt-3"><i class="fas fa-shopping-bag"></i> المنتجات</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>المنتج</th>
                                    <th>الكمية</th>
                                    <th>السعر</th>
                                    <th>الإجمالي</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td>{{ $item->menuItem->name }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>{{ $item->price }} ر.س</td>
                                        <td>{{ $item->price * $item->quantity }} ر.س</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>المجموع:</strong></td>
                                    <td>{{ $order->total }} ر.س</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="mt-4">
                        <label class="fw-bold"><i class="fas fa-map-marker-alt"></i> تحديث موقعي</label>
                        <div id="map" style="height: 300px; margin-top: 10px; border-radius: 10px;"></div>
                        <button id="updateLocationBtn" class="btn btn-warning mt-2 w-100">
                            <i class="fas fa-location-dot"></i> تحديث موقعي الآن
                        </button>
                    </div>

                    <div class="mt-3 d-flex gap-2">
                        <a href="{{ route('driver.dashboard') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-right"></i> رجوع
                        </a>
                        @if ($order->status == 'on_delivery')
                            <form method="POST" action="{{ route('driver.order.complete', $order->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-check"></i> تم التوصيل
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&callback=initMap" async
        defer></script>

    <script>
        let map, marker;

        function initMap() {
            map = new google.maps.Map(document.getElementById('map'), {
                center: {
                    lat: 24.7136,
                    lng: 46.6753
                },
                zoom: 15
            });

            marker = new google.maps.Marker({
                position: {
                    lat: 24.7136,
                    lng: 46.6753
                },
                map: map,
                draggable: true,
                icon: {
                    url: 'https://maps.google.com/mapfiles/ms/icons/truck.png',
                    scaledSize: new google.maps.Size(45, 45)
                }
            });

            // الحصول على الموقع الحالي
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    const pos = {
                        lat: position.coords.latitude,
                        lng: position.coords.longitude
                    };
                    map.setCenter(pos);
                    marker.setPosition(pos);
                });
            }

            // تحديث الموقع عند سحب العلامة
            marker.addListener('dragend', function() {
                const position = marker.getPosition();
                $('#updateLocationBtn').data('lat', position.lat());
                $('#updateLocationBtn').data('lng', position.lng());
            });
        }

        // تحديث الموقع
        $('#updateLocationBtn').click(function() {
            let lat = $(this).data('lat');
            let lng = $(this).data('lng');

            if (!lat || !lng) {
                const position = marker.getPosition();
                lat = position.lat();
                lng = position.lng();
            }

            $.ajax({
                url: '/driver/update-location',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    order_id: {{ $order->id }},
                    latitude: lat,
                    longitude: lng
                },
                success: function() {
                    alert('✅ تم تحديث موقعك بنجاح');
                },
                error: function() {
                    alert('❌ حدث خطأ في تحديث الموقع');
                }
            });
        });
    </script>
@endsection
