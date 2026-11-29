<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — NABD نبض</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg:#f5f7fa; --card:#fff; --text:#0b1f3a; --muted:#5b6b80; --line:#e2e8f0; --brand:#0f2e5a; --danger:#c62828; --ok:#1b7a43; }
        @media (prefers-color-scheme: dark) {
            :root { --bg:#050d1a; --card:#0b1f3a; --text:#e8eef6; --muted:#9fb0c6; --line:#1e3350; --brand:#7fb3ff; --danger:#ff6b6b; --ok:#4cc38a; }
        }
        * { box-sizing:border-box; }
        body { margin:0; background:var(--bg); color:var(--text); font-family:'Cairo',sans-serif; line-height:1.8; }
        header { padding:20px 16px; text-align:center; border-bottom:1px solid var(--line); }
        header a { color:var(--brand); font-weight:700; font-size:22px; text-decoration:none; }
        main { max-width:760px; margin:24px auto; padding:0 16px 48px; }
        .card { background:var(--card); border:1px solid var(--line); border-radius:14px; padding:24px; margin-bottom:20px; }
        h1 { font-size:24px; margin:0 0 8px; }
        h2 { font-size:19px; }
        .en { direction:ltr; text-align:left; }
        .muted { color:var(--muted); }
        label { display:block; font-weight:600; margin:14px 0 6px; }
        input, select { width:100%; padding:11px 12px; border:1px solid var(--line); border-radius:10px; font:inherit; background:var(--bg); color:var(--text); }
        .row { display:flex; gap:10px; }
        .row > :first-child { flex:0 0 110px; }
        .check { display:flex; gap:8px; align-items:flex-start; font-weight:400; }
        .check input { width:auto; margin-top:7px; }
        button { margin-top:18px; width:100%; padding:13px; border:0; border-radius:10px; background:var(--danger); color:#fff; font:inherit; font-weight:700; cursor:pointer; }
        .alert { padding:12px 14px; border-radius:10px; margin-bottom:16px; }
        .alert.err { background:rgba(198,40,40,.1); color:var(--danger); }
        .alert.ok { background:rgba(27,122,67,.12); color:var(--ok); }
        footer { text-align:center; font-size:14px; }
        footer a { color:var(--muted); margin:0 8px; }
    </style>
</head>
<body>
<header><a href="/">NABD · نبض</a></header>
<main>
    @yield('content')
    <footer>
        <a href="{{ route('privacy') }}">سياسة الخصوصية · Privacy</a>
        <a href="{{ route('terms') }}">الشروط · Terms</a>
        <a href="{{ route('delete-account') }}">حذف الحساب · Delete account</a>
    </footer>
</main>
</body>
</html>
