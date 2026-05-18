<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'بيتزا', 'name_ar' => 'بيتزا', 'icon' => '🍕', 'order' => 1, 'is_active' => true],
            ['name' => 'برجر', 'name_ar' => 'برجر', 'icon' => '🍔', 'order' => 2, 'is_active' => true],
            ['name' => 'مشروبات', 'name_ar' => 'مشروبات', 'icon' => '🥤', 'order' => 3, 'is_active' => true],
            ['name' => 'حلويات', 'name_ar' => 'حلويات', 'icon' => '🍰', 'order' => 4, 'is_active' => true],
            ['name' => 'سلطات', 'name_ar' => 'سلطات', 'icon' => '🥗', 'order' => 5, 'is_active' => true],
            ['name' => 'مقبلات', 'name_ar' => 'مقبلات', 'icon' => '🍟', 'order' => 6, 'is_active' => true],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        $this->command->info('✅ تم إضافة التصنيفات بنجاح!');
    }
}
