<<<<<<< HEAD
## ✅ **ملف `README.md` الجاهز للمشروع**

````markdown
# 🍕 نظام تتبع طلبات المطعم - Restaurant Tracker

نظام متكامل لإدارة طلبات المطعم مع تتبع فوري للمناديب باستخدام **Laravel 12 + WebSocket + MySQL**

---

## 📋 **عن المشروع**

هذا النظام يوفر حلولاً متكاملة لإدارة المطاعم، حيث يمكن للعملاء تصفح قائمة الطعام، إنشاء الطلبات، وتتبع موقع المندوب في الوقت الفعلي عبر الخريطة. كما يوفر لوحات تحكم مخصصة للمدير والمناديب.

---

## ✨ **الميزات الرئيسية**

### 👤 **للعميل:**

-   تصفح قائمة الطعام مع صور وأسعار
-   تصفية حسب التصنيفات والمطاعم
-   سلة مشتريات محلية (localStorage)
-   فاتورة حية مع ضريبة 15% ورسوم توصيل
-   إنشاء طلب جديد
-   عرض طلباتي السابقة
-   تتبع موقع المندوب على خريطة حقيقية
-   تحديث فوري للموقع عبر WebSocket

### 🚚 **للمندوب:**

-   لوحة تحكم مخصصة
-   عرض الطلبات المتاحة للتوصيل
-   قبول الطلبات (طلب واحد لمندوب واحد فقط)
-   عرض طلباتي الحالية
-   تحديث موقعه على الخريطة
-   تغيير حالة الطلب إلى "تم التوصيل"
-   تبديل حالة التوفر (متفرغ/غير متفرغ)
-   ملف شخصي مع تعديل البيانات

### 👑 **للمدير:**

-   لوحة تحكم متكاملة
-   إدارة الطلبات (عرض، تغيير الحالة)
-   إدارة المناديب (إضافة، حذف، تبديل الحالة)
-   إدارة قائمة الطعام (إضافة، تعديل، حذف، رفع صور)
-   إدارة العملاء
-   إدارة المستخدمين والصلاحيات
-   التقارير والإحصائيات

---

## 🛠️ **التقنيات المستخدمة**

| التقنية         | الاستخدام                |
| --------------- | ------------------------ |
| Laravel 12      | إطار العمل الأساسي       |
| MySQL           | قاعدة البيانات           |
| Laravel Sanctum | المصادقة وإدارة التوكنات |
| Laravel Reverb  | WebSocket للتحديث الفوري |
| Google Maps API | عرض مواقع المناديب       |
| Bootstrap 5     | تصميم الواجهات           |
| jQuery / AJAX   | التفاعلات الأمامية       |
| localStorage    | حفظ سلة المشتريات        |

---

## 🗃️ **هيكل قاعدة البيانات (7 جداول)**

| الجدول              | الوظيفة               |
| ------------------- | --------------------- |
| `users`             | المستخدمين والأدوار   |
| `vendors`           | الموردين (المطاعم)    |
| `categories`        | تصنيفات الأكل         |
| `menu_items`        | قائمة الطعام مع الصور |
| `orders`            | الطلبات والحالات      |
| `order_items`       | عناصر الطلب           |
| `delivery_tracking` | تتبع مواقع المناديب   |

---

## 🚀 **طريقة التثبيت والتشغيل**

### **المتطلبات:**

-   PHP >= 8.1
-   Composer
-   MySQL
-   Node.js (اختياري)

### **خطوات التثبيت:**

```bash
# 1. استنساخ المشروع
git clone https://github.com/yourusername/restaurant-tracker.git
cd restaurant-tracker

# 2. تثبيت التبعيات
composer install

# 3. نسخ ملف البيئة
cp .env.example .env

# 4. إعداد قاعدة البيانات في ملف .env
DB_DATABASE=restaurant_tracker
DB_USERNAME=root
DB_PASSWORD=

# 5. إنشاء مفتاح التطبيق
php artisan key:generate

# 6. تشغيل الهجرات والسيدرز
php artisan migrate:fresh --seed

# 7. تشغيل السيرفر
php artisan serve

# 8. تشغيل WebSocket (نافذة جديدة)
php artisan reverb:start
```
````

---

## 🔑 **بيانات تسجيل الدخول التجريبية**

| الدور         | البريد الإلكتروني         | كلمة المرور |
| ------------- | ------------------------- | ----------- |
| 👑 مدير       | `admin@restaurant.com`    | `password`  |
| 🚚 مندوب      | `driver@restaurant.com`   | `password`  |
| 👤 عميل       | `customer@restaurant.com` | `password`  |
| 👤 عميل إضافي | `khalid@test.com`         | `password`  |

---

## 🌐 **الروابط الرئيسية**

| الصفحة          | الرابط                              |
| --------------- | ----------------------------------- |
| الصفحة الرئيسية | `http://127.0.0.1:8000/`            |
| قائمة الطعام    | `http://127.0.0.1:8000/menu`        |
| لوحة المدير     | `http://127.0.0.1:8000/admin`       |
| لوحة المندوب    | `http://127.0.0.1:8000/driver`      |
| طلباتي          | `http://127.0.0.1:8000/orders`      |
| تتبع الطلب      | `http://127.0.0.1:8000/track-order` |
| تسجيل الدخول    | `http://127.0.0.1:8000/login`       |

---

## 📁 **هيكل المشروع**

```
restaurant-tracker/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/
│   │   │   │   ├── AuthController.php
│   │   │   │   ├── OrderController.php
│   │   │   │   ├── TrackingController.php
│   │   │   │   ├── DriverController.php
│   │   │   │   └── RestaurantController.php
│   │   │   ├── Admin/
│   │   │   │   ├── AdminController.php
│   │   │   │   ├── OrderController.php
│   │   │   │   ├── DriverController.php
│   │   │   │   └── MenuController.php
│   │   │   ├── Driver/
│   │   │   │   └── DashboardController.php
│   │   │   └── MenuController.php
│   │   └── Middleware/
│   └── Models/
│       ├── User.php
│       ├── Vendor.php
│       ├── Category.php
│       ├── MenuItem.php
│       ├── Order.php
│       ├── OrderItem.php
│       └── DeliveryTracking.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── layouts/
│       ├── admin/
│       ├── driver/
│       ├── menu/
│       ├── orders/
│       ├── checkout.blade.php
│       └── track-order.blade.php
└── routes/
    ├── web.php
    └── api.php
```

---

## 📊 **API Endpoints**

### **المسارات العامة:**

| الطريقة | المسار            | الوظيفة      |
| ------- | ----------------- | ------------ |
| POST    | `/api/login`      | تسجيل الدخول |
| POST    | `/api/register`   | إنشاء حساب   |
| GET     | `/api/menu`       | قائمة الطعام |
| GET     | `/api/categories` | التصنيفات    |

### **المسارات المحمية (تتطلب توكن):**

| الطريقة | المسار                              | الوظيفة            |
| ------- | ----------------------------------- | ------------------ |
| POST    | `/api/customer/orders`              | إنشاء طلب          |
| GET     | `/api/customer/orders`              | طلباتي             |
| POST    | `/api/tracking/update`              | تحديث موقع المندوب |
| GET     | `/api/tracking/order/{id}/location` | تتبع الطلب         |
| POST    | `/api/driver/accept-order/{id}`     | قبول طلب           |

---

## 🎯 **المهام المستقبلية المقترحة**

-   [ ] تفعيل Google Maps API الحقيقية
-   [ ] إضافة صور للأطباق
-   [ ] تصدير التقارير PDF/Excel
-   [ ] تطبيق جوال (Flutter / React Native)
-   [ ] إشعارات SMS/Email
-   [ ] دفع إلكتروني (Stripe/PayPal)

---

## 📞 **التواصل**

للاستفسارات: `your-email@example.com`

---

## 📄 **الترخيص**

MIT License

---

**🚀 مطور بواسطة [Your Name]**

```

---

## ✅ **احفظ هذا الملف في:**

```

README.md

```

**في جذر المشروع (نفس مجلد `composer.json`)** 🚀
```
=======
# restaurant-tracker-Laravel
نظام لإدارة المطاعم والطلبات مع لوحة تحكم للمسؤولين والسائقين، مبني باستخدام Laravel.
>>>>>>> e4af6e29a6ff09e360206b21b2418fcb87b0f27e
