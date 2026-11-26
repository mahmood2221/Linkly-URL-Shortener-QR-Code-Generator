# Linkly — URL Shortener & QR Code Generator

A full-stack URL shortener and SVG QR code generator built with **Laravel 10**, **PHP**, **MySQL**, and **Tailwind CSS**, complete with custom aliases, expiration handling, click analytics, rate limiting, user authentication, a REST API, and automated feature tests.

## Key Features

- **URL Shortening & Custom Aliases:** Generate short links with optional custom aliases (`custom_alias`) and expiration timestamps (`expires_at`).
- **Click Tracking & Link Lifecycle:** Track total clicks (`clicks`), perform `302` redirects for active links, and return `410` Gone for expired links.
- **URL Validation & Rate Limiting:** Validate destination URLs using the custom `SafeUrl` rule and protect shortening endpoints with `throttle:shorten-links`.
- **SVG QR Code Generation:** Generate scalable `SVG` QR codes powered by `simplesoftwareio/simple-qrcode`.
- **Authentication & Dashboard:** Manage links and user accounts through a responsive Blade and Tailwind CSS interface.
- **REST API:** Create short links and QR codes programmatically via `POST /api/shorten`.
- **Automated Testing:** Includes PHPUnit/Pest feature test suites covering link shortening, redirects, expiration, QR generation, and API endpoints.

## Tech Stack

- **Backend:** Laravel 10, PHP 8.1+
- **Database:** MySQL
- **Frontend:** Blade Templates, Tailwind CSS
- **QR Code Package:** `simplesoftwareio/simple-qrcode`
- **Testing:** Laravel Feature Tests

## Prerequisites

- **PHP 8.1+** with the `gd` extension enabled
- **Composer**
- **MySQL** (for example, via XAMPP on Windows)

## Local Installation

1. **Clone the repository and enter the project directory:**

   ```bash
   git clone [https://github.com/mahmood2221/Linkly-URL-Shortener-QR-Code-Generator.git](https://github.com/mahmood2221/Linkly-URL-Shortener-QR-Code-Generator.git)
   cd Linkly-URL-Shortener-QR-Code-Generator
   ```
2. **Install PHP dependencies:**

   ```bash
   composer install
   ```
3. **Create the environment file and generate the application key:**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. **Configure database credentials in `.env` and run migrations:**

   ```bash
   php artisan migrate
   ```
5. **Start the local development server:**

   ```bash
   php artisan serve
   ```

## API Usage

### Shorten a URL

- **Endpoint:** `POST /api/shorten`
- **Headers:** `Content-Type: application/json`, `Accept: application/json`
- **Request Body:**

  ```json
  {
    "original_url": "[https://example.com/articles/laravel-tips](https://example.com/articles/laravel-tips)",
    "custom_alias": "laravel-tips",
    "expires_at": "2026-12-31 23:59:59"
  }
  ```

## Running Tests

Execute the automated feature test suite:

```bash
php artisan test
```

## Author

- **Mahmoud Muhammad Abu Mady** — [GitHub (@mahmood2221)](https://github.com/mahmood2221)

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
