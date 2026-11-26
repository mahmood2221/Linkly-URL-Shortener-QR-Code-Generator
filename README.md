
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
   git clone https://github.com/mahmood2221/Linkly-URL-Shortener-QR-Code-Generator.git
   cd Linkly-URL-Shortener-QR-Code-Generator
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
4. ضبط بيانات قاعدة البيانات في `.env` (مثل `DB_DATABASE=linkly_db`) ثم تشغيل الهجرات:

   ```bash
   php artisan migrate
   ```
5. تشغيل الخادم المحلي:

   ```bash
   php artisan serve
   ```

## استخدام الواجهة البرمجية (API)

**إنشاء رابط مختصر وتوليد QR Code:**

- **Endpoint:** `POST /api/shorten`
- **Body (JSON):**
  ```json
  {
    "original_url": "https://example.com/article",
    "custom_alias": "my-link"
  }
  ```

## تشغيل الاختبارات

```bash
php artisan test
```
