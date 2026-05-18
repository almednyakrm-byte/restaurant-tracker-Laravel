<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MenuItem;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $menuItems = [
            // ========== مطعم الأندلس (vendor_id = 1) ==========

            // بيتزا
            [
                'category_id' => 1,
                'vendor_id' => 1,
                'name' => 'بيتزا مارغريتا',
                'name_ar' => 'بيتزا مارغريتا',
                'description' => 'صلصة طماطم طازجة، جبن موزاريلا، ريحان طازج',
                'description_ar' => 'صلصة طماطم طازجة، جبن موزاريلا، ريحان طازج',
                'price' => 25.00,
                'discount_price' => null,
                'image' => 'https://images.unsplash.com/photo-1604382355076-af4b0eb60143?w=300',
                'is_available' => true,
                'preparation_time' => 15,
            ],
            [
                'category_id' => 1,
                'vendor_id' => 1,
                'name' => 'بيتزا بيبروني',
                'name_ar' => 'بيتزا بيبروني',
                'description' => 'صلصة طماطم، جبن موزاريلا، بيبروني حار',
                'description_ar' => 'صلصة طماطم، جبن موزاريلا، بيبروني حار',
                'price' => 30.00,
                'discount_price' => 28.00,
                'image' => 'https://images.unsplash.com/photo-1628840042765-356cda07504e?w=300',
                'is_available' => true,
                'preparation_time' => 20,
            ],
            [
                'category_id' => 1,
                'vendor_id' => 1,
                'name' => 'بيتزا أربعة أجبان',
                'name_ar' => 'بيتزا أربعة أجبان',
                'description' => 'موزاريلا، شيدر، بارميزان، جبن أزرق',
                'description_ar' => 'موزاريلا، شيدر، بارميزان، جبن أزرق',
                'price' => 35.00,
                'discount_price' => null,
                'image' => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?w=300',
                'is_available' => true,
                'preparation_time' => 18,
            ],

            // برجر
            [
                'category_id' => 2,
                'vendor_id' => 1,
                'name' => 'برجر كلاسيك',
                'name_ar' => 'برجر كلاسيك',
                'description' => 'لحم بقري طازج، خس، طماطم، جبن شيدر، صوص خاص',
                'description_ar' => 'لحم بقري طازج، خس، طماطم، جبن شيدر، صوص خاص',
                'price' => 18.00,
                'discount_price' => 15.00,
                'image' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=300',
                'is_available' => true,
                'preparation_time' => 12,
            ],
            [
                'category_id' => 2,
                'vendor_id' => 1,
                'name' => 'برجر دجاج مقرمش',
                'name_ar' => 'برجر دجاج مقرمش',
                'description' => 'صدر دجاج مقرمش، خس، مايونيز، جبن، صوص الباربكيو',
                'description_ar' => 'صدر دجاج مقرمش، خس، مايونيز، جبن، صوص الباربكيو',
                'price' => 16.00,
                'discount_price' => null,
                'image' => 'https://images.unsplash.com/photo-1562967914-608f82629710?w=300',
                'is_available' => true,
                'preparation_time' => 12,
            ],
            [
                'category_id' => 2,
                'vendor_id' => 1,
                'name' => 'برجر نباتي',
                'name_ar' => 'برجر نباتي',
                'description' => 'برغر فول وفطر، خضروات طازجة، صوص الطحينة',
                'description_ar' => 'برغر فول وفطر، خضروات طازجة، صوص الطحينة',
                'price' => 20.00,
                'discount_price' => 18.00,
                'image' => 'https://images.unsplash.com/photo-1525059696034-4967a8e1dca2?w=300',
                'is_available' => true,
                'preparation_time' => 10,
            ],

            // مشروبات
            [
                'category_id' => 3,
                'vendor_id' => 1,
                'name' => 'كوكا كولا',
                'name_ar' => 'كوكا كولا',
                'description' => 'مشروب غازي مثلج',
                'description_ar' => 'مشروب غازي مثلج',
                'price' => 5.00,
                'discount_price' => null,
                'image' => 'https://images.unsplash.com/photo-1622484211904-c6d2c9b6af8a?w=300',
                'is_available' => true,
                'preparation_time' => 2,
            ],
            [
                'category_id' => 3,
                'vendor_id' => 1,
                'name' => 'عصير برتقال طازج',
                'name_ar' => 'عصير برتقال طازج',
                'description' => 'عصير برتقال طبيعي 100%',
                'description_ar' => 'عصير برتقال طبيعي 100%',
                'price' => 10.00,
                'discount_price' => 8.00,
                'image' => 'https://images.unsplash.com/photo-1613478223719-2ab802602423?w=300',
                'is_available' => true,
                'preparation_time' => 5,
            ],
            [
                'category_id' => 3,
                'vendor_id' => 1,
                'name' => 'موهيتو',
                'name_ar' => 'موهيتو',
                'description' => 'نعناع، ليمون، ماء فوار، سكر',
                'description_ar' => 'نعناع، ليمون، ماء فوار، سكر',
                'price' => 12.00,
                'discount_price' => null,
                'image' => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?w=300',
                'is_available' => true,
                'preparation_time' => 4,
            ],

            // حلويات
            [
                'category_id' => 4,
                'vendor_id' => 1,
                'name' => 'تشيز كيك',
                'name_ar' => 'تشيز كيك',
                'description' => 'تشيز كيك بطبقة التوت وصلصة الفراولة',
                'description_ar' => 'تشيز كيك بطبقة التوت وصلصة الفراولة',
                'price' => 15.00,
                'discount_price' => 12.00,
                'image' => 'https://images.unsplash.com/photo-1524351199678-882a97e2c4f8?w=300',
                'is_available' => true,
                'preparation_time' => 5,
            ],
            [
                'category_id' => 4,
                'vendor_id' => 1,
                'name' => 'براوني بالشوكولاتة',
                'name_ar' => 'براوني بالشوكولاتة',
                'description' => 'براوني بالشوكولاتة الداكنة مع آيس كريم فانيليا',
                'description_ar' => 'براوني بالشوكولاتة الداكنة مع آيس كريم فانيليا',
                'price' => 12.00,
                'discount_price' => null,
                'image' => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?w=300',
                'is_available' => true,
                'preparation_time' => 7,
            ],

            // سلطات
            [
                'category_id' => 5,
                'vendor_id' => 1,
                'name' => 'سلطة سيزر',
                'name_ar' => 'سلطة سيزر',
                'description' => 'خس، دجاج مشوي، جبن بارميزان، خبز محمص، صوص سيزر',
                'description_ar' => 'خس، دجاج مشوي، جبن بارميزان، خبز محمص، صوص سيزر',
                'price' => 18.00,
                'discount_price' => 15.00,
                'image' => 'https://images.unsplash.com/photo-1546793665-c74683f5621b?w=300',
                'is_available' => true,
                'preparation_time' => 8,
            ],

            // مقبلات
            [
                'category_id' => 6,
                'vendor_id' => 1,
                'name' => 'بطاطس مقلية',
                'name_ar' => 'بطاطس مقلية',
                'description' => 'بطاطس طازجة مقلية مع صوص الكاتشاب والمايونيز',
                'description_ar' => 'بطاطس طازجة مقلية مع صوص الكاتشاب والمايونيز',
                'price' => 10.00,
                'discount_price' => null,
                'image' => 'https://images.unsplash.com/photo-1630384060421-cb20d0e0649d?w=300',
                'is_available' => true,
                'preparation_time' => 7,
            ],
            [
                'category_id' => 6,
                'vendor_id' => 1,
                'name' => 'أجنحة دجاج حارة',
                'name_ar' => 'أجنحة دجاج حارة',
                'description' => 'أجنحة دجاج متبلة بالصوص الحار، تقدم مع صلصة الرانش',
                'description_ar' => 'أجنحة دجاج متبلة بالصوص الحار، تقدم مع صلصة الرانش',
                'price' => 22.00,
                'discount_price' => 18.00,
                'image' => 'https://images.unsplash.com/photo-1567620832903-9fc6debc2091?w=300',
                'is_available' => true,
                'preparation_time' => 15,
            ],

            // ========== بيتزا هت (vendor_id = 2) ==========
            [
                'category_id' => 1,
                'vendor_id' => 2,
                'name' => 'بيتزا سوبريم',
                'name_ar' => 'بيتزا سوبريم',
                'description' => 'بيبروني، سجق، فطر، فليفلة، زيتون، بصل',
                'description_ar' => 'بيبروني، سجق، فطر، فليفلة، زيتون، بصل',
                'price' => 45.00,
                'discount_price' => 40.00,
                'image' => 'https://images.unsplash.com/photo-1604382355076-af4b0eb60143?w=300',
                'is_available' => true,
                'preparation_time' => 22,
            ],
            [
                'category_id' => 1,
                'vendor_id' => 2,
                'name' => 'بيتزا الخضار المشكلة',
                'name_ar' => 'بيتزا الخضار المشكلة',
                'description' => 'فطر، فليفلة، زيتون، بصل، طماطم، ذرة',
                'description_ar' => 'فطر، فليفلة، زيتون، بصل، طماطم، ذرة',
                'price' => 38.00,
                'discount_price' => null,
                'image' => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?w=300',
                'is_available' => true,
                'preparation_time' => 18,
            ],

            // ========== برجر كينج (vendor_id = 3) ==========
            [
                'category_id' => 2,
                'vendor_id' => 3,
                'name' => 'وابر',
                'name_ar' => 'وابر',
                'description' => 'لحم بقري مشوي على النار، خس، طماطم، بصل، خيار، صوص',
                'description_ar' => 'لحم بقري مشوي على النار، خس، طماطم، بصل، خيار، صوص',
                'price' => 25.00,
                'discount_price' => 22.00,
                'image' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=300',
                'is_available' => true,
                'preparation_time' => 10,
            ],
            [
                'category_id' => 2,
                'vendor_id' => 3,
                'name' => 'برجر دبل تشيز',
                'name_ar' => 'برجر دبل تشيز',
                'description' => 'شريحتين لحم، شريحتين جبن، خس، صوص',
                'description_ar' => 'شريحتين لحم، شريحتين جبن، خس، صوص',
                'price' => 28.00,
                'discount_price' => null,
                'image' => 'https://images.unsplash.com/photo-1562967914-608f82629710?w=300',
                'is_available' => true,
                'preparation_time' => 12,
            ],
        ];

        foreach ($menuItems as $item) {
            MenuItem::updateOrCreate(
                ['name' => $item['name'], 'vendor_id' => $item['vendor_id']],
                $item
            );
        }

        $this->command->info('✅ تم إضافة عناصر قائمة الطعام مع الصور بنجاح!');
    }
}
