<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // مدير النظام (Admin)
        User::updateOrCreate(
            ['email' => 'admin@restaurant.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'phone' => '0500000001',
                'role' => 'admin',
                'address' => 'الرياض، المملكة العربية السعودية',
                'is_available' => true,
            ]
        );

        // مندوب توصيل (Driver)
        User::updateOrCreate(
            ['email' => 'driver@restaurant.com'],
            [
                'name' => 'Ahmed Driver',
                'password' => Hash::make('password'),
                'phone' => '0500000002',
                'role' => 'driver',
                'address' => 'الرياض، حي النفل',
                'is_available' => true,
            ]
        );

        // عميل (Customer)
        User::updateOrCreate(
            ['email' => 'customer@restaurant.com'],
            [
                'name' => 'Sara Customer',
                'password' => Hash::make('password'),
                'phone' => '0500000003',
                'role' => 'customer',
                'address' => 'الرياض، حي الملقا',
                'is_available' => true,
            ]
        );

        // عميل ثاني
        User::updateOrCreate(
            ['email' => 'khalid@test.com'],
            [
                'name' => 'Khalid Test',
                'password' => Hash::make('password'),
                'phone' => '0500000004',
                'role' => 'customer',
                'address' => 'جدة، حي الروضة',
                'is_available' => true,
            ]
        );

        $this->command->info('✅ تم إضافة المستخدمين بنجاح!');
    }
}
