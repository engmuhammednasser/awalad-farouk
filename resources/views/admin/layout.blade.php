<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'لوحة الإدارة') - Awlad Farouk</title>
    <style>
        :root {
            --bg: #f4f6f8;
            --panel: #ffffff;
            --ink: #1f2933;
            --muted: #667085;
            --line: #d9dee7;
            --soft: #eef2f6;
            --brand: #0f766e;
            --brand-ink: #115e59;
            --danger: #b42318;
            --warning: #b45309;
            --ok: #157f3b;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--bg);
            color: var(--ink);
            font-family: Tahoma, Arial, sans-serif;
            line-height: 1.55;
        }
        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }
        .shell { min-height: 100vh; display: grid; grid-template-columns: 260px minmax(0, 1fr); }
        aside {
            background: #17212b;
            color: #f8fafc;
            padding: 20px 16px;
            position: sticky;
            top: 0;
            height: 100vh;
        }
        .brand { display: grid; gap: 4px; margin-bottom: 22px; }
        .brand strong { font-size: 20px; }
        .brand span { color: #b8c2cc; font-size: 12px; }
        nav { display: grid; gap: 6px; }
        nav a {
            border-radius: 8px;
            color: #dbe4ee;
            display: flex;
            justify-content: space-between;
            padding: 10px 12px;
        }
        nav a.active, nav a:hover { background: #233244; color: #fff; }
        main { min-width: 0; }
        .top {
            background: var(--panel);
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 68px;
            padding: 0 28px;
            position: sticky;
            top: 0;
            z-index: 5;
        }
        .top h1 { margin: 0; font-size: 22px; }
        .content { padding: 24px 28px 44px; }
        .notice, .panel {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 8px;
        }
        .notice { padding: 12px 14px; margin-bottom: 18px; color: var(--brand-ink); border-color: #b8e8df; background: #e8f7f4; }
        .error { color: var(--danger); border-color: #f1b8b2; background: #fff0ee; }
        .panel { margin-bottom: 18px; overflow: hidden; }
        .panel-head {
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 14px 16px;
        }
        .panel-head h2 { margin: 0; font-size: 17px; }
        .panel-body { padding: 16px; }
        .stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin-bottom: 18px; }
        .stat { background: var(--panel); border: 1px solid var(--line); border-radius: 8px; padding: 16px; }
        .stat span { color: var(--muted); display: block; font-size: 12px; margin-bottom: 8px; }
        .stat strong { font-size: 24px; }
        .toolbar { display: flex; flex-wrap: wrap; gap: 10px; align-items: end; }
        .field { display: grid; gap: 6px; }
        label { color: var(--muted); font-size: 12px; }
        input, select, textarea {
            background: #fff;
            border: 1px solid #cfd6df;
            border-radius: 7px;
            color: var(--ink);
            min-height: 38px;
            padding: 8px 10px;
            width: 100%;
        }
        textarea { min-height: 120px; resize: vertical; }
        select[multiple] { min-height: 148px; }
        .grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
        .actions { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
        .btn {
            background: var(--brand);
            border: 1px solid var(--brand);
            border-radius: 7px;
            color: #fff;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 38px;
            padding: 8px 12px;
        }
        .btn.secondary { background: #fff; border-color: #cfd6df; color: var(--ink); }
        .btn.danger { background: #fff; border-color: #f1b8b2; color: var(--danger); }
        .btn.warning { background: #fff; border-color: #f6c477; color: var(--warning); }
        table { border-collapse: collapse; width: 100%; }
        th, td { border-bottom: 1px solid var(--line); padding: 10px; text-align: right; vertical-align: middle; }
        th { background: #f8fafc; color: var(--muted); font-size: 12px; font-weight: 700; }
        tr:last-child td { border-bottom: 0; }
        .thumb { width: 54px; height: 54px; object-fit: contain; background: var(--soft); border: 1px solid var(--line); border-radius: 6px; display: block; }
        .pill { background: var(--soft); border-radius: 999px; color: var(--muted); display: inline-flex; padding: 4px 8px; font-size: 12px; }
        .pill.ok { background: #e6f4ea; color: var(--ok); }
        .pill.warn { background: #fff4df; color: var(--warning); }
        .pill.danger { background: #fff0ee; color: var(--danger); }
        .muted { color: var(--muted); }
        .money { font-weight: 700; color: var(--brand-ink); white-space: nowrap; }
        .pagination { margin-top: 16px; }
        .pagination nav { display: block; }
        .pagination a, .pagination span { margin-inline: 2px; }
        .images-grid { display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 12px; }
        .image-tile { border: 1px solid var(--line); border-radius: 8px; overflow: hidden; background: #fff; }
        .image-tile img { width: 100%; aspect-ratio: 1 / 1; object-fit: contain; background: var(--soft); display: block; padding: 6px; }
        .image-tile .actions { padding: 8px; }
        .description { color: #374151; }
        @media (max-width: 980px) {
            .shell { grid-template-columns: 1fr; }
            aside { position: static; height: auto; }
            nav { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .stats, .grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .grid-2 { grid-template-columns: 1fr; }
            .images-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        @media (max-width: 620px) {
            .top, .content { padding-inline: 16px; }
            .stats, .grid-3, nav { grid-template-columns: 1fr; }
            table { font-size: 13px; }
            th, td { padding: 8px 6px; }
        }
    </style>
</head>
<body>
    <div class="shell">
        <aside>
            <div class="brand">
                <strong>Awlad Farouk</strong>
                <span>لوحة إدارة Laravel</span>
            </div>
            <nav>
                <a @class(['active' => request()->routeIs('admin.dashboard')]) href="{{ route('admin.dashboard') }}">الرئيسية <span>⌂</span></a>
                <a @class(['active' => request()->routeIs('admin.products.*')]) href="{{ route('admin.products.index') }}">المنتجات <span>▦</span></a>
                <a @class(['active' => request()->routeIs('admin.orders.*')]) href="{{ route('admin.orders.index') }}">الطلبات الجديدة <span>◎</span></a>
                <a @class(['active' => request()->routeIs('admin.historical-orders.*')]) href="{{ route('admin.historical-orders.index') }}">الطلبات القديمة <span>◷</span></a>
                <a @class(['active' => request()->routeIs('admin.customers.*')]) href="{{ route('admin.customers.index') }}">العملاء <span>◇</span></a>
                <a @class(['active' => request()->routeIs('admin.shipping.*')]) href="{{ route('admin.shipping.index') }}">الشحن <span>⇄</span></a>
                <a @class(['active' => request()->routeIs('admin.settings.*')]) href="{{ route('admin.settings.edit') }}">الإعدادات <span>⚙</span></a>
                <a href="{{ url('/') }}">واجهة المتجر <span>↗</span></a>
            </nav>
        </aside>
        <main>
            <header class="top">
                <h1>@yield('title', 'لوحة الإدارة')</h1>
                @yield('top-actions')
            </header>
            <section class="content">
                @if (session('status'))
                    <div class="notice">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="notice error">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif
                @yield('content')
            </section>
        </main>
    </div>
</body>
</html>
