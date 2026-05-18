<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'vendor_id',  // ✅ أضف هذ
        'name',
        'name_ar',
        'description',
        'description_ar',
        'price',
        'discount_price',
        'image',
        'is_available',
        'preparation_time'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'is_available' => 'boolean',
        'preparation_time' => 'integer',
    ];

    /**
     * العلاقة مع التصنيف
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // ✅ العلاقة مع المورد (Vendor)
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    /**
     * العلاقة مع عناصر الطلب
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * السعر النهائي (بعد الخصم)
     */
    public function getFinalPriceAttribute()
    {
        return $this->discount_price ?? $this->price;
    }
    // رابط الصورة الكامل
    public function getImageUrlAttribute()
    {
        return $this->image ? asset($this->image) : null;
    }
}
