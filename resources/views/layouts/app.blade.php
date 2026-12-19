<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'نظام اللوحات والبطاقات الأكاديمية')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1d4ed8;
            --primary-dark: #1e3a8a;
            --primary-light: #eff6ff;
            --accent: #3b6cc4;
            --bg: #f1f5f9;
            --surface: #ffffff;
            --text: #0f172a;
            --muted: #64748b;
            --border: #e2e8f0;
            --success: #059669;
            --success-bg: #ecfdf5;
            --danger: #dc2626;
            --danger-bg: #fef2f2;
            --warning: #d97706;
            --warning-bg: #fffbeb;
            --radius: 12px;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Cairo', 'Segoe UI', Tahoma, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
        }
        a { color: var(--primary); text-decoration: none; }
        .navbar {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            color: #fff;
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.15);
        }
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.2rem;
            font-weight: 800;
            color: #fff;
        }
        .navbar-brand svg {
            width: 30px;
            height: 30px;
            flex-shrink: 0;
        }
        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .nav-link {
            color: #dbeafe;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 6px 12px;
            border-radius: 8px;
            transition: background 0.15s;
        }
        .nav-link:hover, .nav-link.active {
            background: rgba(255, 255, 255, 0.14);
            color: #fff;
        }
        .user-pill {
            background: rgba(255, 255, 255, 0.12);
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 0.88rem;
            color: #e2e8f0;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 18px;
            border-radius: 9px;
            border: 1px solid transparent;
            font-family: inherit;
            font-size: 0.92rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-success { background: var(--success); color: #fff; }
        .btn-success:hover { background: #047857; }
        .btn-danger { background: var(--danger); color: #fff; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-outline {
            background: #fff;
            border-color: var(--border);
            color: var(--text);
        }
        .btn-outline:hover { background: #f8fafc; border-color: #cbd5e1; }
        .btn-sm { padding: 5px 11px; font-size: 0.82rem; border-radius: 7px; }
        .container {
            max-width: 1360px;
            margin: 24px auto;
            padding: 0 20px;
        }
        .alert {
            padding: 12px 18px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .alert-success { background: var(--success-bg); color: #065f46; border: 1px solid #a7f3d0; }
        .alert-danger { background: var(--danger-bg); color: #991b1b; border: 1px solid #fecaca; }
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
        }
        .form-control, .form-select {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-family: inherit;
            font-size: 0.92rem;
            background: #fff;
            color: var(--text);
        }
        .form-control:focus, .form-select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.14);
        }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
        }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar no-print">
    <a href="{{ route('professors.index') }}" class="navbar-brand">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="3" width="7" height="7" rx="1"/>
            <rect x="14" y="3" width="7" height="7" rx="1"/>
            <rect x="3" y="14" width="7" height="7" rx="1"/>
            <path d="M14 14h3v3h-3zM17 17h4v4h-4zM14 20h3"/>
        </svg>
        <span>نظام اللوحات والبطاقات الأكاديمية</span>
    </a>
    <div class="navbar-actions">
        <a href="{{ route('professors.index') }}" class="nav-link {{ request()->routeIs('professors.index') ? 'active' : '' }}">إدارة التدريسيين</a>
        <a href="{{ route('professors.print') }}" class="nav-link {{ request()->routeIs('professors.print') ? 'active' : '' }}">الطباعة</a>
    </div>
</nav>

<div class="@yield('container-class', 'container')">
    @if (session('success'))
        <div class="alert alert-success no-print">
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger no-print">
            <ul style="margin:0;padding-right:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</div>

<footer class="no-print" style="text-align:center;padding:18px 16px;margin-top:24px;color:#64748b;font-size:0.86rem;border-top:1px solid #e2e8f0;background:#fff;direction:ltr;">
    made by sirius for information technology
</footer>

@stack('scripts')
</body>
</html>

