<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'latitude',
        'longitude',
        'logo',
        'open_time',
        'close_time',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'open_time' => 'datetime',
        'close_time' => 'datetime',
    ];

    public function menuItems()
    {
        return $this->hasMany(MenuItem::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function isOpen()
    {
        $now = now();
        return $now->between($this->open_time, $this->close_time);
    }
}
