<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('tin.index') }}">
            <span class="badge bg-primary fs-6">📰</span> Lab10 News
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div id="mainNav" class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ !request()->has('danh_muc') && !request()->is('admin*') ? 'active fw-bold' : '' }}" href="{{ route('tin.index') }}">Trang chủ</a>
                </li>
                @if(isset($dsDanhMuc) && $dsDanhMuc->count() > 0)
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->has('danh_muc') ? 'active fw-bold' : '' }}" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Danh mục tin
                        </a>
                        <ul class="dropdown-menu shadow" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-menu-item dropdown-item" href="{{ route('tin.index') }}">Tất cả danh mục</a></li>
                            <li><hr class="dropdown-divider"></li>
                            @foreach($dsDanhMuc as $dm)
                                <li>
                                    <a class="dropdown-item d-flex justify-content-between align-items-center {{ request('danh_muc') == $dm->id ? 'active fw-bold' : '' }}" href="{{ route('tin.index', ['danh_muc' => $dm->id]) }}">
                                        {{ $dm->ten_danh_muc }}
                                        <span class="badge bg-secondary rounded-pill ms-2">{{ $dm->tin_tucs_count ?? $dm->tinTucs->count() }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @endif
            </ul>

            <!-- SEARCH FORM (BT7) -->
            <form action="{{ route('tin.index') }}" method="GET" class="d-flex me-lg-3 my-2 my-lg-0" role="search">
                @if(request('danh_muc'))
                    <input type="hidden" name="danh_muc" value="{{ request('danh_muc') }}">
                @endif
                <div class="input-group">
                    <input class="form-control form-control-sm border-secondary bg-dark text-white" type="search" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm kiếm tiêu đề..." aria-label="Search">
                    <button class="btn btn-primary btn-sm" type="submit">🔍 Tìm</button>
                </div>
            </form>

            <div class="d-flex align-items-center gap-2">
                @auth
                    <span class="text-light small me-2">Chào, {{ auth()->user()->name }}</span>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-warning btn-sm fw-semibold">
                        ⚙️ Quản trị
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline mb-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">Đăng xuất</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm fw-semibold">Đăng nhập</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
