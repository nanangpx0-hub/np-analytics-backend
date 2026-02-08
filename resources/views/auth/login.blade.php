<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - NP Analytics Backend</title>
    <style>
        :root {
            --bg: #f6f7fb;
            --panel: #ffffff;
            --text: #111827;
            --muted: #6b7280;
            --primary: #0f766e;
            --border: #e5e7eb;
        }
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg);
            color: var(--text);
            display: grid;
            place-items: center;
            min-height: 100vh;
        }
        .card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 24px;
            width: min(420px, 92vw);
        }
        h1 { margin: 0 0 12px; font-size: 20px; }
        label { font-weight: 600; display: block; margin: 12px 0 6px; }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border);
            border-radius: 6px;
        }
        .btn {
            margin-top: 16px;
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 6px;
            background: var(--primary);
            color: white;
            font-weight: 600;
            cursor: pointer;
        }
        .error {
            background: #fef2f2;
            color: #991b1b;
            padding: 8px 10px;
            border-radius: 6px;
            margin-bottom: 12px;
        }
        .muted { color: var(--muted); font-size: 13px; }
    </style>
</head>
<body>
    <form class="card" method="POST" action="{{ route('login.attempt') }}">
        @csrf
        <h1>Login Admin</h1>
        <p class="muted">Masuk untuk mengelola data NP Analytics.</p>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required>

        <label for="password">Password</label>
        <input id="password" name="password" type="password" required>

        <label>
            <input type="checkbox" name="remember" value="1">
            Ingat saya
        </label>

        <button class="btn" type="submit">Login</button>
    </form>
</body>
</html>
