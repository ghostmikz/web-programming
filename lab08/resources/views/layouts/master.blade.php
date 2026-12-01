<!doctype html>
<html lang="mn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Lab 08')</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #f2f3f8; color: #333; display: flex; min-height: 100vh; }
        .sidebar { width: 220px; background: #262a38; color: #c9cde0; padding: 20px 0; flex-shrink: 0; }
        .sidebar .group { font-size: 11px; color: #7c8299; padding: 14px 24px 4px; text-transform: uppercase; }
        .sidebar a { display: block; padding: 10px 24px; color: #c9cde0; text-decoration: none; }
        .sidebar a.active { background: #d7263d; color: #fff; }
        .main { flex: 1; padding: 24px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .header h1 { font-size: 20px; margin: 0; }
        .card { background: #fff; border-radius: 4px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,.08); margin-bottom: 20px; }
        .card h2 { font-size: 16px; margin: 0 0 16px; color: #5b64d9; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px; border-bottom: 1px solid #eee; }
        th { background: #3a3f52; color: #fff; font-weight: normal; }
        td a { color: #5b64d9; text-decoration: none; font-weight: bold; }
        label { display: block; font-size: 13px; color: #777; margin-bottom: 6px; }
        input[type=text], input[type=number] { width: 100%; max-width: 360px; padding: 9px; border: 1px solid #ccc; border-radius: 3px; font-size: 14px; }
        button { background: #5b64d9; color: #fff; border: 0; padding: 10px 22px; border-radius: 3px; cursor: pointer; font-size: 14px; }
        .field { margin-bottom: 16px; }
        .error { color: #d7263d; font-size: 13px; margin-top: 6px; }
        .alert-error { background: #fdecee; color: #d7263d; padding: 10px 14px; border-radius: 3px; margin-bottom: 14px; }
        .alert-success { background: #e6f7ec; color: #1d7a3a; padding: 10px 14px; border-radius: 3px; margin-bottom: 14px; }
        .muted { color: #888; font-size: 13px; }
        .detail-grid { display: grid; grid-template-columns: 160px 1fr; gap: 8px 16px; }
        .detail-grid div:nth-child(odd) { color: #777; }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="group">Lab 08 - Part 1</div>
        <a href="/student" class="{{ request()->is('student*') ? 'active' : '' }}">Students</a>
        <a href="/search" class="{{ request()->is('search') ? 'active' : '' }}">Search</a>

        <div class="group">Lab 08 - Part 2</div>
        <a href="/account" class="{{ request()->is('account*') ? 'active' : '' }}">Accounts</a>
        <a href="/transaction" class="{{ request()->is('transaction') ? 'active' : '' }}">Transaction</a>
    </aside>

    <main class="main">
        @yield('content')
    </main>
</body>
</html>
