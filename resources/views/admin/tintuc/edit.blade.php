@extends('admin.layout')

@section('title', 'Chỉnh Sửa Bài Viết #' . $tin->id . ' - Admin Lab10 News')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold text-dark mb-0">✏️ Chỉnh Sửa Bài Viết #{{ $tin->id }}</h1>
    <a href="{{ route('admin.tin.index') }}" class="btn btn-outline-secondary">
        &larr; Quay lại danh sách
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <form action="{{ route('admin.tin.update', $tin->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="tieude" class="form-label fw-bold">Tiêu đề bài viết <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('tieude') is-invalid @enderror" id="tieude" name="tieude" value="{{ old('tieude', $tin->tieude) }}" required>
                @error('tieude')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="danh_muc_id" class="form-label fw-bold">Danh mục tin</label>
                    <select class="form-select @error('danh_muc_id') is-invalid @enderror" id="danh_muc_id" name="danh_muc_id">
                        <option value="">-- Chọn danh mục --</option>
                        @foreach($dsDanhMuc as $dm)
                            <option value="{{ $dm->id }}" {{ old('danh_muc_id', $tin->danh_muc_id) == $dm->id ? 'selected' : '' }}>
                                {{ $dm->ten_danh_muc }}
                            </option>
                        @endforeach
                    </select>
                    @error('danh_muc_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="hinhanh_file" class="form-label fw-bold">Ảnh minh họa hiện tại: <code>{{ $tin->hinhanh }}</code></label>
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <img src="{{ asset('images/news/' . ($tin->hinhanh ?? 'no-image.jpg')) }}" class="rounded border object-cover" style="width: 80px; height: 50px;" onerror="this.src='{{ asset('images/news/no-image.jpg') }}'">
                        <input type="file" class="form-control form-control-sm" id="hinhanh_file" name="hinhanh_file">
                    </div>
                    <input type="text" class="form-control form-control-sm" name="hinhanh" value="{{ old('hinhanh', $tin->hinhanh) }}" placeholder="Tên file ảnh...">
                </div>
            </div>

            <div class="mb-3">
                <label for="tomtat" class="form-label fw-bold">Tóm tắt ngắn</label>
                <textarea class="form-control @error('tomtat') is-invalid @enderror" id="tomtat" name="tomtat" rows="3">{{ old('tomtat', $tin->tomtat) }}</textarea>
                @error('tomtat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="noidung" class="form-label fw-bold">Nội dung chi tiết <span class="text-danger">*</span></label>
                <textarea class="form-control @error('noidung') is-invalid @enderror" id="noidung" name="noidung" rows="8" required>{{ old('noidung', $tin->noidung) }}</textarea>
                @error('noidung')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.tin.index') }}" class="btn btn-secondary">Hủy bỏ</a>
                <button type="submit" class="btn btn-warning px-4 fw-bold">💾 Cập nhật thay đổi</button>
            </div>
        </form>
    </div>
</div>
@endsection
