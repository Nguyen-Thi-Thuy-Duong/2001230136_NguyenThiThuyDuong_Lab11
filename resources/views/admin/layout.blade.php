<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Quản trị - Lab10 News')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f1f5f9; min-height: 100vh; display: flex; flex-direction: column; }
        .admin-sidebar { min-height: calc(100vh - 56px); background: #1e293b; color: #fff; }
        .admin-sidebar a { color: #cbd5e1; text-decoration: none; padding: 10px 15px; display: block; border-radius: 6px; }
        .admin-sidebar a:hover, .admin-sidebar a.active { background: #334155; color: #fff; font-weight: 600; }
        main { flex: 1; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold" href="{{ route('admin.tin.index') }}">
                ⚙️ Admin Dashboard - Lab10 News
            </a>
            <div class="ms-auto d-flex align-items-center gap-2">
                <a href="{{ route('tin.index') }}" class="btn btn-outline-light btn-sm" target="_blank">
                    🌐 Xem Website (Client) &rarr;
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 col-lg-2 admin-sidebar p-3 d-none d-md-block">
                <div class="text-uppercase small text-muted font-monospace fw-bold mb-2">Quản lý</div>
                <a href="{{ route('admin.tin.index') }}" class="{{ request()->routeIs('admin.tin.index') ? 'active' : '' }}">
                    📰 Danh sách tin tức
                </a>
                <a href="{{ route('admin.tin.create') }}" class="{{ request()->routeIs('admin.tin.create') ? 'active' : '' }}">
                    ➕ Thêm bài viết mới
                </a>
            </div>
            <main class="col-md-9 col-lg-10 ms-sm-auto p-4">
                <x-alert />
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
