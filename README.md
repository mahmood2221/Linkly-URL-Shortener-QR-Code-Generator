# Linkly — URL Shortener & QR Code Generator

تطبيق اختصار روابط وتوليد رموز **QR Code** مبني باستخدام **Laravel 10** و**PHP** و**MySQL** و**Tailwind CSS**، مع دعم واجهة برمجية (API) واختبارات آلية.

## أبرز المزايا

- اختصار الروابط مع دعم الأسماء المخصصة (`custom_alias`) وتواريخ الانتهاء (`expires_at`).
- تتبع عدد النقرات (`clicks`) وإعادة التوجيه (`302`) ومنع الوصول للروابط المنتهية (`410`).
- التحقق من سلامة الروابط عبر قاعدة `SafeUrl` وتحديد معدل الطلبات (`throttle:shorten-links`).
- توليد رموز **QR Code** بصيغة `SVG` عبر `simplesoftwareio/simple-qrcode` ونقطة نهاية `POST /api/shorten`.
- لوحة تحكم وواجهة مستخدم متجاوبة مع إدارة حسابات المستخدمين.

## متطلبات التشغيل

- PHP 8.1+ مع تفعيل إضافة `gd`
- Composer
- MySQL (مثل XAMPP على Windows)

## خطوات التثبيت والتشغيل محلياً

1. استنساخ المستودع والدخول إلى المجلد:

   ```bash
   git clone [https://github.com/mahmood2221/linkly.git](https://github.com/mahmood2221/linkly.git)
   cd linkly
   ```
2. تثبيت حزم PHP:

   ```bash
   composer install
   ```
3. إعداد ملف البيئة وتوليد المفتاح:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. ضبط بيانات قاعدة البيانات في `.env` ثم تشغيل الهجرات:

   ```bash
   php artisan migrate
   ```
5. تشغيل الخادم المحلي:

   ```bash
   php artisan serve
   ```

## تشغيل الاختبارات

```bash
php artisan test
```<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>
```
