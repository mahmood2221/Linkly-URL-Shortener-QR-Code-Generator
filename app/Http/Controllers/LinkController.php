<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Rules\SafeUrl;

class LinkController extends Controller
{
    public function index()
    {
        $links = Link::latest()->take(10)->get();

        return view('linkly', compact('links'));
    }

    public function store(Request $request)
    {
$validated = $request->validate([
    'original_url' => ['required', 'url', 'max:2048', new SafeUrl()],
    'custom_alias' => ['nullable', 'alpha_dash', 'min:3', 'max:20', 'unique:links,short_code', 'not_in:login,register,logout,dashboard,shorten,api'],
    'expires_at'   => ['nullable', 'date', 'after:now'],
]);

        $shortCode = $validated['custom_alias'] ?? $this->generateUniqueCode();

        $link = Link::create([
            'user_id'      => auth()->id(),
            'original_url' => $validated['original_url'],
            'short_code'   => $shortCode,
            'expires_at'   => $validated['expires_at'] ?? null,
        ]);

        $shortUrl = url('/' . $link->short_code);

        if ($request->wantsJson()) {
            return response()->json([
                'short_url'    => $shortUrl,
                'short_code'   => $link->short_code,
                'original_url' => $link->original_url,
                'clicks'       => $link->clicks,
                'created_at'   => $link->created_at?->diffForHumans(),
            ], 201);
        }

        return back()->with('short_url', $shortUrl);
    }

    public function redirect(string $code)
    {
        $link = Link::where('short_code', $code)->firstOrFail();

        if ($link->expires_at && now()->greaterThan($link->expires_at)) {
            abort(410, 'انتهت صلاحية هذا الرابط المختصر.');
        }

        $link->increment('clicks');

        return redirect()->away($link->original_url);
    }

    private function generateUniqueCode(int $length = 6): string
    {
        do {
            $code = Str::random($length);
        } while (Link::where('short_code', $code)->exists());

        return $code;
    }


    public function dashboard()
    {
        $links = Link::where('user_id', Auth::id())
            ->latest()
            ->get();

        $totalClicks = $links->sum('clicks');

        return view('dashboard', compact('links', 'totalClicks'));
    }

    public function destroy(Link $link)
    {
        abort_if($link->user_id !== Auth::id(), 403, 'غير مصرح لك بحذف هذا الرابط.');

        $link->delete();

        return back()->with('status', 'تم حذف الرابط بنجاح.');
    }


}
