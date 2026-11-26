<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول – Linkly</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #0b1020; color: #eef2ff; display: grid; place-items: center; min-height: 100vh; margin: 0; padding: 16px; }
        .card { width: 100%; max-width: 420px; background: #121a31; border: 1px solid rgba(255,255,255,.1); border-radius: 16px; padding: 24px; }
        h1 { font-size: 1.4rem; margin-bottom: 16px; }
        label { display: block; margin-bottom: 6px; font-size: .9rem; color: #cbd5e1; }
        input[type="email"], input[type="password"] { width: 100%; padding: 11px 12px; border-radius: 10px; border: 1px solid rgba(255,255,255,.12); background: #182342; color: #fff; margin-bottom: 14px; box-sizing: border-box; }
        .btn { width: 100%; padding: 12px; border: none; border-radius: 10px; background: #6366f1; color: #fff; font-weight: 700; cursor: pointer; }
        .err { background: rgba(239,68,68,.15); color: #fca5a5; padding: 10px; border-radius: 10px; margin-bottom: 14px; font-size: .88rem; }
        .foot { margin-top: 14px; font-size: .9rem; color: #9aa7cc; text-align: center; }
        a { color: #a5b4fc; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <h1>تسجيل الدخول إلى Linkly</h1>
        @if ($errors->any())
            <div class="err">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label for="email">البريد الإلكتروني</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>

            <label for="password">كلمة المرور</label>
            <input type="password" id="password" name="password" required>

            <label style="display:flex;align-items:center;gap:8px;margin-bottom:16px;">
                <input type="checkbox" name="remember"> تذكرني
            </label>

            <button type="submit" class="btn">دخول</button>
        </form>
        <div class="foot">
            ليس لديك حساب؟ <a href="{{ route('register') }}">إنشاء حساب جديد</a> · <a href="{{ route('links.index') }}">الرئيسية</a>
        </div>
    </div>
</body>
</html>
