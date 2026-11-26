<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Linkly – اختصار الروابط الذكي</title>
    <style>
        :root {
            --bg: #0b1020;
            --card: #121a31;
            --card-2: #182342;
            --text: #eef2ff;
            --muted: #9aa7cc;
            --accent: #6366f1;
            --accent-hover: #4f46e5;
            --success: #10b981;
            --danger: #ef4444;
            --border: rgba(255, 255, 255, 0.09);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: system-ui, -apple-system, "Segoe UI", Tahoma, sans-serif;
            background: radial-gradient(circle at top, #172242 0%, var(--bg) 60%);
            color: var(--text);
            min-height: 100vh;
            padding: 32px 16px 64px;
            line-height: 1.6;
        }

        .navbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 12px 18px;
    margin-bottom: 24px;
}

.brand {
    font-weight: 800;
    font-size: 1.05rem;
    color: var(--text);
    text-decoration: none;
}

.nav-links {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.nav-user {
    color: var(--muted);
    font-size: 0.9rem;
}

.nav-link {
    display: inline-flex;
    align-items: center;
    padding: 7px 13px;
    border-radius: 10px;
    font-size: 0.9rem;
    font-weight: 600;
    text-decoration: none;
    color: var(--text);
    background: var(--card-2);
    border: 1px solid var(--border);
    cursor: pointer;
    transition: background 0.2s, border-color 0.2s;
}

.nav-link:hover {
    border-color: rgba(99, 102, 241, 0.5);
}

.nav-link-primary {
    background: var(--accent);
    border-color: var(--accent);
    color: #fff;
}

.nav-link-primary:hover {
    background: var(--accent-hover);
}

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        header {
            text-align: center;
            margin-bottom: 32px;
        }

        .badge {
            display: inline-block;
            background: rgba(99, 102, 241, 0.16);
            color: #a5b4fc;
            border: 1px solid rgba(99, 102, 241, 0.35);
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 0.85rem;
            margin-bottom: 12px;
        }

        h1 {
            font-size: 2.1rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 1rem;
            max-width: 580px;
            margin: 0 auto;
        }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.35);
            margin-bottom: 28px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
        }

        @media (min-width: 680px) {
            .form-grid.two-cols {
                grid-template-columns: 1fr 1fr;
            }
        }

        label {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 6px;
            color: #dce3ff;
        }

        input {
            width: 100%;
            background: var(--card-2);
            border: 1px solid var(--border);
            color: var(--text);
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 0.98rem;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.22);
        }

        input::placeholder {
            color: #6f7c9f;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 13px 22px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
        }

        .btn:hover:not(:disabled) {
            background: var(--accent-hover);
        }

        .btn:active:not(:disabled) {
            transform: scale(0.99);
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .btn-copy {
            background: rgba(16, 185, 129, 0.16);
            color: #6ee7b7;
            border: 1px solid rgba(16, 185, 129, 0.35);
            padding: 8px 14px;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-copy:hover {
            background: rgba(16, 185, 129, 0.26);
        }

        .result-box {
            display: none;
            margin-top: 20px;
            padding: 16px;
            border-radius: 14px;
            background: rgba(16, 185, 129, 0.09);
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .result-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .short-link-text {
            font-weight: 700;
            font-size: 1.05rem;
            color: #a7f3d0;
            word-break: break-all;
            text-decoration: none;
        }

        .error-box {
            display: none;
            margin-top: 14px;
            padding: 12px 14px;
            border-radius: 12px;
            background: rgba(239, 68, 68, 0.14);
            border: 1px solid rgba(239, 68, 68, 0.35);
            color: #fca5a5;
            font-size: 0.92rem;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .section-title {
            font-size: 1.15rem;
            font-weight: 700;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: right;
            font-size: 0.93rem;
        }

        th, td {
            padding: 12px 10px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        th {
            color: var(--muted);
            font-weight: 600;
            font-size: 0.85rem;
        }

        .url-truncate {
            max-width: 260px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            color: var(--muted);
            direction: ltr;
            text-align: left;
        }

        .short-pill {
            display: inline-block;
            background: rgba(99, 102, 241, 0.15);
            color: #c7d2fe;
            padding: 4px 10px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            direction: ltr;
        }

        .clicks-badge {
            display: inline-block;
            background: var(--card-2);
            border: 1px solid var(--border);
            padding: 3px 10px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.85rem;
        }

        .empty-state {
            text-align: center;
            color: var(--muted);
            padding: 28px 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <nav class="navbar">
    <a href="{{ route('links.index') }}" class="brand">Linkly</a>

    <div class="nav-links">
        @auth
            <span class="nav-user">مرحباً، {{ auth()->user()->name }}</span>
            <a href="{{ route('dashboard') }}" class="nav-link nav-link-primary">لوحة التحكم</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="nav-link">تسجيل الخروج</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="nav-link">تسجيل الدخول</a>
            <a href="{{ route('register') }}" class="nav-link nav-link-primary">إنشاء حساب</a>
        @endauth
    </div>
</nav>
        <header>
            <div class="badge">Linkly • Smart URL Shortener</div>
            <h1>اختصر روابطك الطويلة بلمسة واحدة</h1>
            <p class="subtitle">أنشئ روابط مختصرة، أضف اسماً مخصصاً أو تاريخ انتهاء، وراقب عدد النقرات الفعلي على كل رابط.</p>
        </header>

        <section class="card">
            <form id="shorten-form" action="{{ route('links.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div>
                        <label for="original_url">الرابط الأصلي *</label>
                        <input
                            type="url"
                            id="original_url"
                            name="original_url"
                            placeholder="https://example.com/articles/programming/backend-development"
                            required
                        >
                    </div>

                    <div class="form-grid two-cols">
                        <div>
                            <label for="custom_alias">اسم مخصص (اختياري)</label>
                            <input
                                type="text"
                                id="custom_alias"
                                name="custom_alias"
                                placeholder="مثال: my-link"
                                pattern="[A-Za-z0-9_-]{3,20}"
                            >
                        </div>

                        <div>
                            <label for="expires_at">تاريخ انتهاء الصلاحية (اختياري)</label>
                            <input
                                type="datetime-local"
                                id="expires_at"
                                name="expires_at"
                            >
                        </div>
                    </div>

                    <div>
                        <button type="submit" id="submit-btn" class="btn">
                            إنشاء الرابط المختصر
                        </button>
                    </div>
                </div>
            </form>

            <div id="error-box" class="error-box"></div>

           <div id="result-box" class="result-box">
    <div class="result-row">
        <div>
            <div style="font-size: 0.82rem; color: #6ee7b7; margin-bottom: 2px;">الرابط المختصر جاهز:</div>
            <a id="result-link" href="#" target="_blank" rel="noopener noreferrer" class="short-link-text"></a>
        </div>
        <button type="button" id="copy-btn" class="btn-copy">نسخ الرابط</button>
    </div>

    <div id="qr-preview" style="margin-top: 14px; display: none;">
        <div style="font-size: 0.85rem; color: #a7f3d0; margin-bottom: 8px;">رمز QR Code للرابط المختصر:</div>
        <div id="qr-container" style="background: #ffffff; padding: 10px; border-radius: 12px; display: inline-block;"></div>
    </div>
</div>
                        <a id="result-link" href="#" target="_blank" rel="noopener noreferrer" class="short-link-text"></a>
                    </div>
                    <button type="button" id="copy-btn" class="btn-copy">نسخ الرابط</button>
                </div>
            </div>
        </section>

        <section class="card">
            <div class="section-header">
                <h2 class="section-title">أحدث الروابط والنقرات</h2>
                <span style="font-size: 0.85rem; color: var(--muted);">تحدّث النقرات عند فتح الرابط</span>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>الرابط المختصر</th>
                            <th>الرابط الأصلي</th>
                            <th>النقرات</th>
                            <th>منذ</th>
                        </tr>
                    </thead>
                    <tbody id="links-tbody">
                        @forelse ($links as $link)
                            @php $fullShortUrl = url('/' . $link->short_code); @endphp
                            <tr>
                                <td>
                                    <a href="{{ $fullShortUrl }}" target="_blank" rel="noopener noreferrer" class="short-pill">
                                        {{ $fullShortUrl }}
                                    </a>
                                </td>
                                <td>
                                    <div class="url-truncate" title="{{ $link->original_url }}">
                                        {{ $link->original_url }}
                                    </div>
                                </td>
                                <td>
                                    <span class="clicks-badge">{{ $link->clicks }}</span>
                                </td>
                                <td style="color: var(--muted); white-space: nowrap;">
                                    {{ $link->created_at?->diffForHumans() }}
                                </td>
                            </tr>
                        @empty
                            <tr id="empty-row">
                                <td colspan="4" class="empty-state">لا توجد روابط مختصرة بعد. ابدأ بإنشاء أول رابط بالأعلى!</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <script>
        const form = document.getElementById('shorten-form');
        const submitBtn = document.getElementById('submit-btn');
        const errorBox = document.getElementById('error-box');
        const resultBox = document.getElementById('result-box');
        const resultLink = document.getElementById('result-link');
        const copyBtn = document.getElementById('copy-btn');
        const linksTbody = document.getElementById('links-tbody');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text ?? '';
            return div.innerHTML;
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            errorBox.style.display = 'none';
            errorBox.textContent = '';
            submitBtn.disabled = true;
            submitBtn.textContent = 'جاري الإنشاء...';

            const formData = new FormData(form);
            const payload = Object.fromEntries(formData.entries());

            if (!payload.custom_alias) delete payload.custom_alias;
            if (!payload.expires_at) delete payload.expires_at;

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify(payload),
                });

                const data = await response.json();

                if (!response.ok) {
                    const messages = data.errors
                        ? Object.values(data.errors).flat().join(' • ')
                        : (data.message || 'تعذر إنشاء الرابط، تحقق من المدخلات.');
                    errorBox.textContent = messages;
                    errorBox.style.display = 'block';
                    return;
                }

                resultLink.href = data.short_url;
                resultLink.textContent = data.short_url;
                copyBtn.textContent = 'نسخ الرابط';
                resultBox.style.display = 'block';

               const qrPreview = document.getElementById('qr-preview');
const qrContainer = document.getElementById('qr-container');

if (data.short_code && qrPreview && qrContainer) {
    const qrRes = await fetch(`/api/links/${encodeURIComponent(data.short_code)}/qr`);
    if (qrRes.ok) {
        const svgText = await qrRes.text();
        qrContainer.innerHTML = svgText;
        qrPreview.style.display = 'block';
    } else {
        qrPreview.style.display = 'none';
    }
}

                const emptyRow = document.getElementById('empty-row');
                if (emptyRow) emptyRow.remove();

                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>
                        <a href="${escapeHtml(data.short_url)}" target="_blank" rel="noopener noreferrer" class="short-pill">
                            ${escapeHtml(data.short_url)}
                        </a>
                    </td>
                    <td>
                        <div class="url-truncate" title="${escapeHtml(data.original_url)}">
                            ${escapeHtml(data.original_url)}
                        </div>
                    </td>
                    <td>
                        <span class="clicks-badge">${Number(data.clicks ?? 0)}</span>
                    </td>
                    <td style="color: var(--muted); white-space: nowrap;">
                        ${escapeHtml(data.created_at || 'الآن')}
                    </td>
                `;
                linksTbody.prepend(row);

                form.reset();
            } catch (err) {
                errorBox.textContent = 'حدث خطأ في الاتصال بالخادم.';
                errorBox.style.display = 'block';
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'إنشاء الرابط المختصر';
            }
        });

        copyBtn.addEventListener('click', async () => {
            const textToCopy = resultLink.textContent;
            if (!textToCopy) return;

            try {
                await navigator.clipboard.writeText(textToCopy);
                copyBtn.textContent = 'تم النسخ ✓';
                setTimeout(() => {
                    copyBtn.textContent = 'نسخ الرابط';
                }, 2000);
            } catch {
                copyBtn.textContent = 'تعذر النسخ';
            }
        });
    </script>
</body>
</html>
