<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * الأعمدة القابلة للتعبئة
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'address',
        'is_available',
        'current_latitude',
        'current_longitude',
        'last_location_update'
    ];

    /**
     * الأعمدة المخفية
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * تحويل أنواع البيانات
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_available' => 'boolean',
        'current_latitude' => 'decimal:8',
        'current_longitude' => 'decimal:8',
        'last_location_update' => 'datetime',
    ];

    // ========== العلاقات ==========

    /**
     * الطلبات التي قام بها العميل
     */
    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id');
    }

    /**
     * الطلبات التي يوصله المندوب
     */
    public function deliveries()
    {
        return $this->hasMany(Order::class, 'driver_id');
    }

    /**
     * مواقع التتبع الخاصة بالمندوب
     */
    public function trackingLocations()
    {
        return $this->hasMany(DeliveryTracking::class, 'driver_id');
    }

    // ========== دوال التحقق من الصلاحيات ==========

    /**
     * التحقق من أن المستخدم أدمن
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * التحقق من أن المستخدم مندوب
     */
    public function isDriver()
    {
        return $this->role === 'driver';
    }

    /**
     * التحقق من أن المستخدم عميل
     */
    public function isCustomer()
    {
        return $this->role === 'customer';
    }

    // ========== دوال الموقع ==========

    /**
     * تحديث موقع المندوب الحالي
     */
    public function updateLocation($latitude, $longitude)
    {
        $this->current_latitude = $latitude;
        $this->current_longitude = $longitude;
        $this->last_location_update = now();
        $this->save();
    }

    /**
     * جلب المناديب المتفرغين ضمن نطاق محدد
     */
    public static function getAvailableDrivers($lat, $lng, $radiusKm = 5)
    {
        return self::where('role', 'driver')
            ->where('is_available', true)
            ->whereNotNull('current_latitude')
            ->whereNotNull('current_longitude')
            ->select('*')
            ->selectRaw(
                '(6371 * acos(cos(radians(?)) * cos(radians(current_latitude)) * cos(radians(current_longitude) - radians(?)) + sin(radians(?)) * sin(radians(current_latitude)))) AS distance',
                [$lat, $lng, $lat]
            )
            ->having('distance', '<=', $radiusKm)
            ->orderBy('distance', 'asc');
    }

    // ========== دوال مساعدة أخرى ==========

    /**
     * هل المندوب متفرغ حالياً؟
     */
    public function isAvailable()
    {
        return $this->isDriver() && $this->is_available;
    }

    /**
     * تحديث حالة التوفر
     */
    public function setAvailability($status)
    {
        $this->is_available = $status;
        $this->save();
    }
}
