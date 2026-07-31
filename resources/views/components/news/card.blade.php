@props(['tin'])

<div class="card h-100 shadow-sm border-0 overflow-hidden">
    <div class="position-relative">
        <img
            src="{{ asset('images/news/' . ($tin->hinhanh ?? 'no-image.jpg')) }}"
            class="card-img-top object-cover"
            alt="{{ $tin->tieude }}"
            onerror="this.src='//via.placeholder.com/300x200?text=No+Image'"
        >
        @if($tin->danhMuc)
            <span class="position-absolute top-0 end-0 m-2 badge bg-primary shadow-sm" style="font-size: 0.75rem;">
                {{ $tin->danhMuc->ten_danh_muc }}
            </span>
        @endif
    </div>
    <div class="card-body d-flex flex-column p-4">
        <h5 class="card-title mb-2 fs-6 fw-bold">
            @if(!empty($tin->slug))
                <a href="{{ route('tin.show', $tin->slug) }}" class="stretched-link text-decoration-none">
                    {{ $tin->tieude }}
                </a>
            @else
                <span class="text-dark">{{ $tin->tieude }}</span>
            @endif
        </h5>
        @if($tin->tomtat)
            <p class="card-text text-muted small mb-3">
                {{ \Illuminate\Support\Str::limit($tin->tomtat, 110) }}
            </p>
        @endif
        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center small text-muted">
            <span>📅 {{ $tin->ngaydang ? \Illuminate\Support\Carbon::parse($tin->ngaydang)->format('d/m/Y') : '' }}</span>
            <span class="text-primary font-weight-semibold">Chi tiết &rarr;</span>
        </div>
    </div>
</div>