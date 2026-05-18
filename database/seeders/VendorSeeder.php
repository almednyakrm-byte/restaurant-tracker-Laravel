<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vendor;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
        $vendors = [
            [
                'name' => 'مطعم الأندلس',
                'email' => 'alandalus@restaurant.com',
                'phone' => '0500000010',
                'address' => 'الرياض، حي العليا',
                'latitude' => 24.7136,
                'longitude' => 46.6753,
                'open_time' => '09:00',
                'close_time' => '23:00',
                'is_active' => true,
            ],
            [
                'name' => 'بيتزا هت',
                'email' => 'pizzahut@restaurant.com',
                'phone' => '0500000011',
                'address' => 'الرياض، حي الملقا',
                'latitude' => 24.7550,
                'longitude' => 46.7380,
                'open_time' => '10:00',
                'close_time' => '00:00',
                'is_active' => true,
            ],
            [
                'name' => 'برجر كينج',
                'email' => 'burgerking@restaurant.com',
                'phone' => '0500000012',
                'address' => 'الرياض، حي النهضة',
                'latitude' => 24.6850,
                'longitude' => 46.6850,
                'open_time' => '11:00',
                'close_time' => '02:00',
                'is_active' => true,
            ],
        ];

        foreach ($vendors as $vendor) {
            Vendor::updateOrCreate(
                ['email' => $vendor['email']],
                $vendor
            );
        }

        $this->command->info('✅ تم إضافة الموردين بنجاح!');
    }
}
