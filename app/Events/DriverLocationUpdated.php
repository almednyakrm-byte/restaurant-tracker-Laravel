<?php

namespace App\Events;

use App\Models\Order;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DriverLocationUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $orderId;
    public $latitude;
    public $longitude;
    public $driverName;

    /**
     * إنشاء حدث جديد
     */
    public function __construct($orderId, $latitude, $longitude, $driverName)
    {
        $this->orderId = $orderId;
        $this->latitude = $latitude;
        $this->longitude = $longitude;
        $this->driverName = $driverName;
    }

    /**
     * القناة التي سيتم البث عليها
     */
    public function broadcastOn()
    {
        return new Channel('order.' . $this->orderId);
    }

    /**
     * اسم الحدث
     */
    public function broadcastAs()
    {
        return 'driver.location.updated';
    }

    /**
     * البيانات المرسلة
     */
    public function broadcastWith()
    {
        return [
            'order_id' => $this->orderId,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'driver_name' => $this->driverName,
            'updated_at' => now()->toDateTimeString()
        ];
    }
}
