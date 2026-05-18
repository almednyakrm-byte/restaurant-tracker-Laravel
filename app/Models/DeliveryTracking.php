<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class DeliveryTracking extends Model
{
    use HasFactory;

    protected $table = 'delivery_tracking';

    protected $fillable = [
        'order_id',
        'driver_id',
        'latitude',
        'longitude',
        'recorded_at'
    ];

    protected $casts = [
        'recorded_at' => 'datetime',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    /**
     * تسجيل موقع جديد للمندوب
     */
    public static function recordLocation($orderId, $driverId, $latitude, $longitude)
    {
        return self::create([
            'order_id' => $orderId,
            'driver_id' => $driverId,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'recorded_at' => now(),
        ]);
    }

    /**
     * جلب جميع مواقع طلب معين
     */
    public static function forOrder($orderId)
    {
        return self::where('order_id', $orderId);
    }

    /**
     * ترتيب زمني تصاعدي (الأقدم أولاً)
     */
    public function scopeChronological($query)
    {
        return $query->orderBy('recorded_at', 'asc');
    }

    /**
     * حساب المسافة الإجمالية لرحلة التوصيل (بالكيلومترات)
     */
    public static function getTotalDistanceForOrder($orderId)
    {
        $locations = self::forOrder($orderId)
            ->chronological()
            ->get();

        if ($locations->count() < 2) {
            return 0;
        }

        $totalDistance = 0;
        for ($i = 1; $i < $locations->count(); $i++) {
            $totalDistance += self::calculateDistance(
                $locations[$i - 1]->latitude,
                $locations[$i - 1]->longitude,
                $locations[$i]->latitude,
                $locations[$i]->longitude
            );
        }

        return round($totalDistance, 2);
    }

    /**
     * حساب مدة التوصيل (بالدقائق)
     */
    public static function getDeliveryDuration($orderId)
    {
        $locations = self::forOrder($orderId)
            ->chronological()
            ->get();

        if ($locations->isEmpty()) {
            return 0;
        }

        $startTime = $locations->first()->recorded_at;
        $endTime = $locations->last()->recorded_at;

        return $startTime->diffInMinutes($endTime);
    }

    /**
     * حساب متوسط السرعة (كم/ساعة)
     */
    public static function getAverageSpeed($orderId)
    {
        $distance = self::getTotalDistanceForOrder($orderId);
        $durationHours = self::getDeliveryDuration($orderId) / 60;

        if ($durationHours <= 0 || $distance <= 0) {
            return 0;
        }

        return round($distance / $durationHours, 2);
    }

    /**
     * حساب المسافة بين نقطتين باستخدام Haversine formula
     */
    private static function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // كيلومترات

        $latDelta = deg2rad($lat2 - $lat1);
        $lonDelta = deg2rad($lon2 - $lon1);

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($lonDelta / 2) * sin($lonDelta / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    // العلاقات
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }
}
