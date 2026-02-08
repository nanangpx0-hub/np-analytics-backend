<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'NP Analytics Backend' }}</title>
    <style>
        :root {
            --bg: #f6f7fb;
            --panel: #ffffff;
            --text: #111827;
            --muted: #6b7280;
            --primary: #0f766e;
            --primary-dark: #115e59;
            --border: #e5e7eb;
            --danger: #b91c1c;
            --warning: #b45309;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text);
            background: var(--bg);
        }
        a { color: var(--primary); text-decoration: none; }
        a:hover { color: var(--primary-dark); }
        header {
            background: var(--panel);
            border-bottom: 1px solid var(--border);
            padding: 16px 0;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .nav {
            display: flex;
            gap: 16px;
            align-items: center;
            flex-wrap: wrap;
        }
        .brand {
            font-weight: 700;
            margin-right: 16px;
        }
        .nav-right {
            margin-left: auto;
            display: flex;
            gap: 12px;
            align-items: center;
        }
        .btn {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 6px;
            border: 1px solid transparent;
            background: var(--primary);
            color: #fff;
            font-weight: 600;
            cursor: pointer;
        }
        .btn.secondary {
            background: #e5e7eb;
            color: #111827;
            border-color: #d1d5db;
        }
        .btn.danger {
            background: var(--danger);
        }
        .card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }
        th, td {
            text-align: left;
            padding: 10px 8px;
            border-bottom: 1px solid var(--border);
            vertical-align: top;
        }
        th {
            color: var(--muted);
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        .muted { color: var(--muted); }
        .flash {
            border-radius: 8px;
            padding: 10px 12px;
            margin: 12px 0;
        }
        .flash.success { background: #ecfdf3; color: #166534; }
        .flash.error { background: #fef2f2; color: #991b1b; }
        .form-grid {
            display: grid;
            gap: 12px;
        }
        label { font-weight: 600; display: block; margin-bottom: 6px; }
        input, select, textarea {
            width: 100%;
            padding: 8px 10px;
            border-radius: 6px;
            border: 1px solid var(--border);
            font-size: 14px;
        }
        textarea { min-height: 120px; }
        .row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
        }
        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            background: #e2e8f0;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <header>
        <div class="container nav">
            <div class="brand">NP Analytics Backend</div>
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.categories.index') }}">Kategori</a>
            <a href="{{ route('admin.indicators.index') }}">Indikator</a>
            <a href="{{ route('admin.phenomena.index') }}">Fenomena</a>
            <div class="nav-right">
                <span class="muted">{{ auth()->user()?->email }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn secondary" type="submit">Logout</button>
                </form>
            </div>
        </div>
    </header>

    <main class="container" style="padding: 24px 20px 48px;">
        @if (session('status'))
            <div class="flash success">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="flash error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
