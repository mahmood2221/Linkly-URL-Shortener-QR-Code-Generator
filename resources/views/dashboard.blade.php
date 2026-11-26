<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم – Linkly</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #0b1020; color: #eef2ff; margin: 0; padding: 28px 16px 64px; }
        .container { max-width: 960px; margin: 0 auto; }
        .top { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 24px; }
        .actions { display: flex; gap: 10px; align-items: center; }
        .btn { background: #6366f1; color: #fff; border: none; padding: 9px 14px; border-radius: 10px; text-decoration: none; font-weight: 600; cursor: pointer; font-size: .9rem; }
        .btn-sec { background: #182342; color: #e2e8f0; border: 1px solid rgba(255,255,255,.12); }
        .btn-del { background: rgba(239,68,68,.16); color: #fca5a5; border: 1px solid rgba(239,68,68,.35); padding: 6px 12px; border-radius: 8px; cursor: pointer; font-weight: 600; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; margin-bottom: 24px; }
        .stat { background: #121a31; border: 1px solid rgba(255,255,255,.09); border-radius: 14px; padding: 18px; }
        .stat .num { font-size: 1.6rem; font-weight: 800; color: #a5b4fc; }
        .card { background: #121a31; border: 1px solid rgba(255,255,255,.09); border-radius: 16px; padding: 20px; }
        table { width: 100%; border-collapse: collapse; text-align: right; font-size: .92rem; }
        th, td { padding: 12px 10px; border-bottom: 1px solid rgba(255,255,255,.08); vertical-align: middle; }
        th { color: #9aa7cc; font-size: .84rem; }
        .pill { background: rgba(99,102,241,.15); color: #c7d2fe; padding: 4px 10px; border-radius: 8px; text-decoration: none; direction: ltr; display: inline-block; }
        .orig { max-width: 240px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: #9aa7cc; direction: ltr; text-align: left; }
        .alert { background: rgba(16,185,129,.14); border: 1px solid rgba(16,185,129,.35); color: #6ee7b7; padding: 12px 14px; border-radius: 12px; margin-bottom: 18px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="top">
            <div>
                <h1 style="margin:0;font-size:1.6rem;">لوحة تحكم {{ auth()->user()->name }}</h1>
                <div style="color:#9aa7cc;font-size:.9rem;">إدارة روابطك المختصرة ومتابعة النقرات</div>
            </div>
            <div class="actions">
                <a href="{{ route('links.index') }}" class="btn btn-sec">اختصار رابط جديد</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sec">تسجيل الخروج</button>
                </form>
            </div>
        </div>

        @if (session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif

        <div class="stats">
            <div class="stat">
                <div style="color:#9aa7cc;font-size:.85rem;">إجمالي روابطك</div>
                <div class="num">{{ $links->count() }}</div>
            </div>
            <div class="stat">
                <div style="color:#9aa7cc;font-size:.85rem;">مجموع النقرات</div>
                <div class="num">{{ $totalClicks }}</div>
            </div>
        </div>

        <div class="card" style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>الرابط المختصر</th>
                        <th>الرابط الأصلي</th>
                        <th>النقرات</th>
                        <th>الانتهاء</th>
                        <th>إجراء</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($links as $link)
                        @php $shortUrl = url('/' . $link->short_code); @endphp
                        <tr>
                            <td><a href="{{ $shortUrl }}" target="_blank" rel="noopener noreferrer" class="pill">{{ $shortUrl }}</a></td>
                            <td><div class="orig" title="{{ $link->original_url }}">{{ $link->original_url }}</div></td>
                            <td><strong>{{ $link->clicks }}</strong></td>
                            <td style="color:#9aa7cc;">{{ $link->expires_at ? $link->expires_at->format('Y-m-d H:i') : 'بدون انتهاء' }}</td>
                            <td>
                                <form method="POST" action="{{ route('links.destroy', $link) }}" onsubmit="return confirm('هل تريد حذف هذا الرابط؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-del">حذف</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;color:#9aa7cc;padding:24px;">لم تقم بإنشاء أي روابط بعد.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
