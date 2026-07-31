@extends('admin.layout')

@section('title', 'Quản lý Bài Viết - Admin Lab10 News')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">📰 Quản lý Bài Viết</h1>
        <p class="text-muted small mb-0">Bài tập 6: Trang quản trị CRUD tin tức đơn giản</p>
    </div>
    <a href="{{ route('admin.tin.create') }}" class="btn btn-primary shadow-sm">
        ➕ Thêm bài viết mới
    </a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-3">
        <form action="{{ route('admin.tin.index') }}" method="GET" class="row g-2">
            <div class="col-md-6">
                <input type="text" name="keyword" class="form-control" value="{{ request('keyword') }}" placeholder="Nhập tiêu đề cần tìm...">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-secondary w-100">🔍 Tìm kiếm</button>
            </div>
            @if(request('keyword'))
                <div class="col-md-2">
                    <a href="{{ route('admin.tin.index') }}" class="btn btn-outline-secondary w-100">✖ Xóa lọc</a>
                </div>
            @endif
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th style="width: 100px;">Hình ảnh</th>
                        <th>Tiêu đề & Danh mục</th>
                        <th>Tóm tắt</th>
                        <th style="width: 120px;">Ngày đăng</th>
                        <th style="width: 160px;" class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dsTin as $tin)
                        <tr>
                            <td class="fw-bold text-primary">#{{ $tin->id }}</td>
                            <td>
                                <img src="{{ asset('images/news/' . ($tin->hinhanh ?? 'no-image.jpg')) }}" class="rounded object-cover" style="width: 70px; height: 50px;" alt="{{ $tin->tieude }}" onerror="this.src='{{ asset('images/news/no-image.jpg') }}'">
                            </td>
                            <td>
                                <a href="{{ route('tin.show', $tin->slug) }}" target="_blank" class="fw-bold text-dark text-decoration-none d-block">
                                    {{ $tin->tieude }}
                                </a>
                                @if($tin->danhMuc)
                                    <span class="badge bg-secondary mt-1">{{ $tin->danhMuc->ten_danh_muc }}</span>
                                @endif
                            </td>
                            <td class="small text-muted">
                                {{ \Illuminate\Support\Str::limit($tin->tomtat, 70) }}
                            </td>
                            <td class="small text-muted">
                                {{ \Illuminate\Support\Carbon::parse($tin->ngaydang)->format('d/m/Y') }}
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.tin.edit', $tin->id) }}" class="btn btn-outline-warning" title="Chỉnh sửa">
                                        ✏️ Sửa
                                    </a>
                                    <form action="{{ route('admin.tin.destroy', $tin->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa bài viết này không?');" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Xóa">
                                            🗑️ Xóa
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Chưa có bài viết nào trong hệ thống.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($dsTin->hasPages())
        <div class="card-footer bg-white py-3 d-flex justify-content-center">
            {{ $dsTin->links() }}
        </div>
    @endif
</div>
@endsection
