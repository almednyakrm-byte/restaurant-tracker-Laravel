<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'order_number',
        'user_id',
        'driver_id',
        'status',
        'subtotal',
        'delivery_fee',
        'total',
        'address',
        'phone',
        'notes',
        'delivered_at'
    ];

    protected $casts = [
        'delivered_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    /**
     * الحالات المتاحة للطلب (ثوابت)
     */
    const STATUS_PENDING = 'pending';
    const STATUS_CONFIRMED = 'confirmed';
    const STATUS_PREPARING = 'preparing';
    const STATUS_READY = 'ready';
    const STATUS_ON_DELIVERY = 'on_delivery';
    const STATUS_DELIVERED = 'delivered';
    const STATUS_CANCELLED = 'cancelled';

    /**
     * قائمة الحالات مع ترجمتها
     */
    public static function getStatuses()
    {
        return [
            self::STATUS_PENDING => 'قيد الانتظار',
            self::STATUS_CONFIRMED => 'تم التأكيد',
            self::STATUS_PREPARING => 'جاري التحضير',
            self::STATUS_READY => 'جاهز للتوصيل',
            self::STATUS_ON_DELIVERY => 'قيد التوصيل',
            self::STATUS_DELIVERED => 'تم التوصيل',
            self::STATUS_CANCELLED => 'ملغي'
        ];
    }

    // ========== العلاقات ==========

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function trackingLocations()
    {
        return $this->hasMany(DeliveryTracking::class);
    }

    // ========== الدوال المساعدة (مع static) ==========

    /**
     * توليد رقم طلب فريد (static)
     */
    public static function generateOrderNumber()
    {
        return 'ORD-' . strtoupper(uniqid());
    }

    /**
     * تحديث إجمالي الطلب
     */
    public function updateTotal()
    {
        $subtotal = $this->items->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        $this->subtotal = $subtotal;
        $this->total = $subtotal + $this->delivery_fee;
        $this->save();
    }

    /**
     * جلب آخر موقع مسجل للطلب
     */
    public function getLastLocation()
    {
        return $this->trackingLocations()
            ->latest('recorded_at')
            ->first();
    }

    /**
     * الحصول على نص الحالة بالعربية
     */
    public function getStatusText()
    {
        $statuses = self::getStatuses();
        return $statuses[$this->status] ?? $this->status;
    }

    /**
     * تحديث حالة الطلب
     */
    public function updateStatus($newStatus)
    {
        $statuses = self::getStatuses();

        if (!array_key_exists($newStatus, $statuses)) {
            return false;
        }

        $this->status = $newStatus;

        if ($newStatus === self::STATUS_DELIVERED) {
            $this->delivered_at = now();
        }

        $this->save();
        return true;
    }

    /**
     * التحقق من إمكانية إلغاء الطلب
     */
    public function canBeCancelled()
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_CONFIRMED]);
    }

    /**
     * التحقق من إمكانية تعيين مندوب
     */
    public function canAssignDriver()
    {
        return $this->status === self::STATUS_READY && is_null($this->driver_id);
    }

    /**
     * تعيين مندوب للطلب
     */
    public function assignDriver($driverId)
    {
        if (!$this->canAssignDriver()) {
            return false;
        }

        $this->driver_id = $driverId;
        $this->status = self::STATUS_ON_DELIVERY;
        $this->save();
        return true;
    }
    // أضف هذه الدوال في نهاية الكلاس

    /**
     * نطاق لجلب طلبات مندوب معين
     */
    public function scopeForDriver($query, $driverId)
    {
        return $query->where('driver_id', $driverId);
    }

    /**
     * نطاق لجلب الطلبات النشطة (غير المكتملة)
     */
    public function scopeActive($query)
    {
        return $query->whereNotIn('status', ['delivered', 'cancelled']);
    }

    /**
     * نطاق لطلبات اليوم
     */
    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    /**
     * نطاق لطلبات هذا الأسبوع
     */
    public function scopeThisWeek($query)
    {
        return $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    /**
     * لون الحالة (للواجهة)
     */
    public function getStatusColor()
    {
        $colors = [
            'pending' => 'warning',
            'confirmed' => 'info',
            'preparing' => 'primary',
            'ready' => 'success',
            'on_delivery' => 'danger',
            'delivered' => 'success',
            'cancelled' => 'danger'
        ];

        return $colors[$this->status] ?? 'secondary';
    }
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
