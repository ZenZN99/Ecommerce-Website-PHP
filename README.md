# Zen Store

متجر إلكتروني احترافي مبني بـ **PHP + MySQL + CSS + JavaScript** (بدون أي framework — أكواد صافية وسهلة التعديل).

## المميزات
- عرض المنتجات مع تصنيفات، بحث، وخصومات (سعر قديم/جديد)
- صفحة تفاصيل منتج + منتجات مشابهة
- سلة تسوق (Session-based) + تعديل الكمية + حذف
- تسجيل حساب / دخول / خروج (كلمات مرور مشفّرة bcrypt + حماية CSRF)
- Checkout كامل مع حفظ الطلب وتحديث المخزون تلقائياً (باستخدام DB Transactions)
- صفحة "طلباتي" للعميل
- **لوحة تحكم Admin** كاملة:
  - Dashboard بإحصائيات (منتجات، طلبات، عملاء، إيرادات)
  - إدارة المنتجات (إضافة/تعديل/حذف + رفع صورة)
  - إدارة التصنيفات
  - إدارة الطلبات وتغيير حالتها
- تصميم متجاوب بالكامل (Responsive) لكل الشاشات

## طريقة التشغيل (XAMPP / Laragon / أي سيرفر PHP+MySQL)

1. انسخ مجلد `zen-store` بالكامل إلى مجلد السيرفر لديك:
   - XAMPP: `htdocs/zen-store`
   - Laragon: `www/zen-store`

2. أنشئ قاعدة بيانات MySQL ثم استورد ملف `database.sql`:
   - افتح phpMyAdmin
   - أنشئ قاعدة بيانات (أو دع السكربت ينشئها تلقائياً لأنه يحتوي `CREATE DATABASE`)
   - استورد ملف `database.sql`

3. تأكد من بيانات الاتصال في `config/db.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'zen_store');
define('DB_USER', 'root');
define('DB_PASS', '');
```

4. عدّل ثابت `BASE_URL` في `config/functions.php` إذا اختلف اسم المجلد:
```php
define('BASE_URL', '/zen-store');
```

5. افتح المتصفح على:
```
http://localhost/zen-store/index.php
```

## إنشاء حساب أدمن
1. سجّل حساب عادي من صفحة `register.php`.
2. من phpMyAdmin نفّذ:
```sql
UPDATE users SET role = 'admin' WHERE email = 'بريدك@example.com';
```
3. سجّل الدخول وستنتقل تلقائياً للوحة التحكم `admin/index.php`.

## هيكل المشروع
```
zen-store/
├── admin/              لوحة التحكم
│   ├── includes/
│   ├── index.php       Dashboard
│   ├── products.php    إدارة المنتجات
│   ├── product-form.php إضافة/تعديل منتج
│   ├── categories.php  إدارة التصنيفات
│   └── orders.php      إدارة الطلبات
├── assets/
│   ├── css/            style.css + admin.css
│   ├── js/              script.js
│   └── images/          صورة افتراضية
├── config/
│   ├── db.php           اتصال قاعدة البيانات
│   └── functions.php    دوال مساعدة + حماية + الجلسة
├── includes/            header/footer/product-card مشتركة
├── uploads/              صور المنتجات المرفوعة
├── database.sql         قاعدة البيانات كاملة + بيانات تجريبية
├── index.php             الصفحة الرئيسية
├── product.php           صفحة تفاصيل منتج
├── cart.php / add_to_cart.php / update_cart.php / remove_from_cart.php
├── checkout.php          الدفع وإنشاء الطلب
├── orders.php            طلبات العميل
├── login.php / register.php / logout.php
```

## ملاحظات أمان مطبّقة
- كل الاستعلامات تستخدم **Prepared Statements** (PDO) لمنع SQL Injection
- كلمات المرور مشفّرة بـ `password_hash()` (bcrypt)
- حماية **CSRF Token** في كل النماذج الحساسة (تسجيل، دخول، طلب)
- تنظيف كل المخرجات بـ `htmlspecialchars()` لمنع XSS
- التحقق من نوع وحجم الصور عند الرفع + حظر تنفيذ PHP داخل مجلد `uploads`
- التحقق من المخزون داخل Transaction عند إتمام الطلب لمنع البيع الزائد

## طريقة الدفع
النظام الحالي يعتمد **الدفع عند الاستلام (Cash on Delivery)**. لإضافة بوابة دفع إلكتروني (Stripe/PayPal) يمكن ربطها داخل `checkout.php` بسهولة.
