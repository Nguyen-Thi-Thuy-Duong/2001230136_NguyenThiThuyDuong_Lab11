@extends('layout')

@section('title', 'Danh sách tin tức - Lab10 News')

@section('content')
<div class="row">
    <!-- NỘI DUNG CHÍNH (MAIN CONTENT) -->
    <div class="col-lg-8 mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 pb-2 border-bottom">
            <div>
                <h1 class="h3 mb-1 text-dark fw-bold">Danh sách tin tức</h1>
                @if(!empty($keyword))
                    <span class="badge bg-warning text-dark me-2">🔍 Tìm kiếm: "{{ $keyword }}"</span>
                @endif
                @if(isset($selectedCategory) && $selectedCategory)
                    <span class="badge bg-info text-dark">📂 Danh mục: {{ $selectedCategory->ten_danh_muc }}</span>
                @endif
            </div>

            @if(!empty($keyword) || (isset($selectedCategory) && $selectedCategory))
                <a href="{{ route('tin.index') }}" class="btn btn-sm btn-outline-secondary mt-2 mt-sm-0">
                    ✖ Bỏ lọc / Xem tất cả
                </a>
            @endif
        </div>

        @if($dsTin->isEmpty())
            <div class="alert alert-info shadow-sm p-4 text-center">
                <h5>Chưa có bài viết nào phù hợp.</h5>
                <p class="mb-0 text-muted">Vui lòng thử từ khóa khác hoặc bỏ bộ lọc danh mục.</p>
                <a href="{{ route('tin.index') }}" class="btn btn-primary btn-sm mt-3">Xem tất cả tin tức</a>
            </div>
        @else
            <div class="row g-4">
                @foreach($dsTin as $tin)
                    <div class="col-md-6">
                        <x-news.card :tin="$tin" />
                    </div>
                @endforeach
            </div>

            <!-- PHÂN TRANG (BT4, BT7) -->
            <div class="mt-5 d-flex justify-content-center">
                {{ $dsTin->links() }}
            </div>
        @endif
    </div>

    <!-- CỘT BÊN SIDEBAR (PARTIALS - BT8) -->
    <div class="col-lg-4">
        @include('partials.sidebar')
    </div>
</div>
@endsection
