@extends('layout')

@section('title', $tin->tieude . ' - Lab10 News')

@section('content')
<div class="row">
    <div class="col-lg-8 mb-4">
        <article class="card shadow-sm border-0 overflow-hidden">
            @if($tin->hinhanh)
                <img src="{{ asset('images/news/' . $tin->hinhanh) }}" class="card-img-top w-100" style="max-height: 420px; object-fit: cover;" alt="{{ $tin->tieude }}" onerror="this.src='{{ asset('images/news/no-image.jpg') }}'">
            @endif

            <div class="card-body p-4 p-md-5">
                <header class="mb-4 pb-3 border-bottom">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        @if($tin->danhMuc)
                            <a href="{{ route('tin.index', ['danh_muc' => $tin->danhMuc->id]) }}" class="badge bg-primary text-decoration-none">
                                {{ $tin->danhMuc->ten_danh_muc }}
                            </a>
                        @endif
                        <span class="text-muted small">
                            🕒 Ngày đăng: {{ \Illuminate\Support\Carbon::parse($tin->ngaydang)->format('d/m/Y H:i') }}
                        </span>
                    </div>

                    <h1 class="h2 fw-bold text-dark mb-3">{{ $tin->tieude }}</h1>

                    @if($tin->tomtat)
                        <div class="p-3 bg-light rounded-3 text-muted fst-italic border-start border-4 border-primary">
                            {{ $tin->tomtat }}
                        </div>
                    @endif
                </header>

                <div class="fs-5 lh-lg mb-5 text-justify" style="color: #334155;">
                    {!! nl2br(e($tin->noidung)) !!}
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('tin.index') }}" class="btn btn-secondary shadow-sm">
                        ← Quay lại danh sách tin
                    </a>

                    <a href="{{ route('admin.tin.edit', $tin->id) }}" class="btn btn-outline-warning btn-sm">
                        ✏️ Sửa bài viết (Admin)
                    </a>
                </div>
            </div>
        </article>

        <!-- BÀI VIẾT LIÊN QUAN -->
        @if(isset($tinLienQuan) && $tinLienQuan->count() > 0)
            <div class="mt-5">
                <h4 class="h5 fw-bold mb-3">📰 Bài viết cùng chuyên mục</h4>
                <div class="row g-3">
                    @foreach($tinLienQuan as $item)
                        <div class="col-md-6">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="card-body p-3">
                                    <h6 class="card-title fw-bold mb-2">
                                        <a href="{{ route('tin.show', $item->slug) }}" class="text-decoration-none text-dark">
                                            {{ $item->tieude }}
                                        </a>
                                    </h6>
                                    <div class="small text-muted">
                                        🕒 {{ \Illuminate\Support\Carbon::parse($item->ngaydang)->format('d/m/Y') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- CỘT BÊN SIDEBAR -->
    <div class="col-lg-4">
        @include('partials.sidebar')
    </div>
</div>
@endsection
