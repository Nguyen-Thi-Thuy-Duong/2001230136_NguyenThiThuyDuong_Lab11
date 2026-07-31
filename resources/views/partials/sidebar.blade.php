<!-- SIDEBAR PARTIAL (BT8) -->
<aside class="mb-4">
    <!-- KHUNG DANH MỤC TIN TỨC (BT5) -->
    @if(isset($dsDanhMuc) && $dsDanhMuc->count() > 0)
        <div class="card shadow-sm mb-4 border-0">
            <div class="card-header bg-primary text-white fw-bold">
                📂 Danh mục tin tức
            </div>
            <div class="list-group list-group-flush">
                <a href="{{ route('tin.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ !request('danh_muc') ? 'active fw-bold' : '' }}">
                    Tất cả tin tức
                    <span class="badge bg-secondary rounded-pill">Tất cả</span>
                </a>
                @foreach($dsDanhMuc as $dm)
                    <a href="{{ route('tin.index', ['danh_muc' => $dm->id]) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ request('danh_muc') == $dm->id ? 'active fw-bold' : '' }}">
                        {{ $dm->ten_danh_muc }}
                        <span class="badge bg-light text-dark border rounded-pill">{{ $dm->tin_tucs_count ?? $dm->tinTucs->count() }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <!-- KHUNG TIN MỚI NHẤT -->
    @if(isset($tinMoiNhat) && $tinMoiNhat->count() > 0)
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white fw-bold">
                🔥 Tin mới nhất
            </div>
            <div class="list-group list-group-flush">
                @foreach($tinMoiNhat as $item)
                    <a href="{{ route('tin.show', $item->slug) }}" class="list-group-item list-group-item-action py-3">
                        <div class="fw-semibold text-dark mb-1 hover-primary" style="font-size: 0.95rem;">
                            {{ $item->tieude }}
                        </div>
                        <div class="small text-muted d-flex justify-content-between">
                            <span>🕒 {{ \Illuminate\Support\Carbon::parse($item->ngaydang)->format('d/m/Y') }}</span>
                            @if($item->danhMuc)
                                <span class="badge bg-secondary">{{ $item->danhMuc->ten_danh_muc }}</span>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</aside>
