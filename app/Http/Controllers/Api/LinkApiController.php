<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Link;
use App\Rules\SafeUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class LinkApiController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'original_url' => ['required', 'url', 'max:2048', new SafeUrl()],
            'custom_alias' => ['nullable', 'alpha_dash', 'min:3', 'max:20', 'unique:links,short_code', 'not_in:login,register,logout,dashboard,shorten,api'],
            'expires_at'   => ['nullable', 'date', 'after:now'],
        ]);

        $shortCode = $validated['custom_alias'] ?? $this->generateUniqueCode();

        $link = Link::create([
            'user_id'      => $request->user()?->id,
            'original_url' => $validated['original_url'],
            'short_code'   => $shortCode,
            'expires_at'   => $validated['expires_at'] ?? null,
        ]);

        $shortUrl = url('/' . $link->short_code);

        return response()->json([
            'message'      => 'تم إنشاء الرابط المختصر بنجاح.',
            'short_url'    => $shortUrl,
            'short_code'   => $link->short_code,
            'qr_url'       => route('api.links.qr', ['code' => $link->short_code]),
            'qr_svg'       => (string) QrCode::format('svg')->size(220)->generate($shortUrl),
            'clicks'       => $link->clicks,
            'expires_at'   => $link->expires_at,
        ], 201);
    }

    public function qr(string $code)
    {
        $link = Link::where('short_code', $code)->firstOrFail();
        $shortUrl = url('/' . $link->short_code);

        $svg = QrCode::format('svg')
            ->size(260)
            ->margin(1)
            ->generate($shortUrl);

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
        ]);
    }

    private function generateUniqueCode(int $length = 6): string
    {
        do {
            $code = Str::random($length);
        } while (Link::where('short_code', $code)->exists());

        return $code;
    }
}
