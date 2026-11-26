<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;

class SafeUrl implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail('صيغة الرابط غير صالحة.');
            return;
        }

        $parts = parse_url(trim($value));
        $scheme = strtolower($parts['scheme'] ?? '');
        $host = strtolower($parts['host'] ?? '');

        if (! in_array($scheme, ['http', 'https'], true) || $host === '') {
            $fail('يُسمح فقط بالروابط التي تبدأ بـ http:// أو https://.');
            return;
        }

        $blockedHosts = [
            'localhost',
            '127.0.0.1',
            '0.0.0.0',
            '::1',
        ];

        if (in_array($host, $blockedHosts, true) || Str::endsWith($host, ['.local', '.localhost', '.internal'])) {
            $fail('لا يُسمح باختصار الروابط المحلية أو الداخلية.');
            return;
        }

        // تجنب حلقات إعادة التوجيه نحو نفس النطاق المحلي
        $appHost = strtolower(parse_url(config('app.url'), PHP_URL_HOST) ?? '');
        if ($appHost !== '' && $host === $appHost) {
            $fail('لا يُسمح باختصار روابط تابعة لنفس نطاق المنصة.');
        }
    }
}
