<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    /**
     * اسم الجدول المرتبط بالموديل
     */
    protected $table = 'order_items';

    /**
     * الأعمدة القابلة للتعبئة (Mass Assignment)
     */
    protected $fillable = [
        'order_id',
        'menu_item_id',
        'quantity',
        'price',
        'notes'
    ];

    /**
     * تحويل أنواع البيانات
     */
    protected $casts = [
        'quantity' => 'integer',
        'price' => 'decimal:2',
    ];

    // ========== العلاقات ==========

    /**
     * العلاقة مع الطلب (Order)
     * كل عنصر طلب يتبع لطلب واحد
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * العلاقة مع عنصر القائمة (MenuItem)
     * كل عنصر طلب يشير إلى وجبة محددة من قائمة الطعام
     */
    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class);
    }

    // ========== الدوال المساعدة ==========

    /**
     * حساب الإجمالي لهذا العنصر (السعر × الكمية)
     *
     * @return float
     */
    public function getTotalAttribute()
    {
        return $this->price * $this->quantity;
    }

    /**
     * الحصول على اسم الوجبة بسهولة (من خلال العلاقة)
     *
     * @return string|null
     */
    public function getItemNameAttribute()
    {
        return $this->menuItem?->name;
    }

    /**
     * زيادة الكمية بمقدار محدد
     *
     * @param int $amount
     * @return $this
     */
    public function incrementQuantity($amount = 1)
    {
        $this->quantity += $amount;
        $this->save();

        // تحديث إجمالي الطلب بعد تغيير الكمية
        $this->order?->updateTotal();

        return $this;
    }

    /**
     * إنقاص الكمية بمقدار محدد
     *
     * @param int $amount
     * @return $this
     */
    public function decrementQuantity($amount = 1)
    {
        if ($this->quantity - $amount <= 0) {
            $this->delete();
        } else {
            $this->quantity -= $amount;
            $this->save();
        }

        // تحديث إجمالي الطلب بعد تغيير الكمية
        $this->order?->updateTotal();

        return $this;
    }
}
