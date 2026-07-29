@extends('admin.layout')

@section('title', 'Thêm Bài Viết Mới - Admin Lab10 News')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold text-dark mb-0">➕ Thêm Bài Viết Mới</h1>
    <a href="{{ route('admin.tin.index') }}" class="btn btn-outline-secondary">
        &larr; Quay lại danh sách
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <form action="{{ route('admin.tin.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="tieude" class="form-label fw-bold">Tiêu đề bài viết <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('tieude') is-invalid @enderror" id="tieude" name="tieude" value="{{ old('tieude') }}" placeholder="Nhập tiêu đề tin tức..." required>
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
                            <option value="{{ $dm->id }}" {{ old('danh_muc_id') == $dm->id ? 'selected' : '' }}>
                                {{ $dm->ten_danh_muc }}
                            </option>
                        @endforeach
                    </select>
                    @error('danh_muc_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="hinhanh_file" class="form-label fw-bold">Ảnh minh họa (Upload tệp)</label>
                    <input type="file" class="form-control @error('hinhanh_file') is-invalid @enderror" id="hinhanh_file" name="hinhanh_file">
                    <div class="form-text">Hoặc nhập tên tệp ảnh có sẵn trong <code>public/images/news/</code> bên dưới:</div>
                    <input type="text" class="form-control form-control-sm mt-1" name="hinhanh" value="{{ old('hinhanh') }}" placeholder="Ví dụ: 1.jpg">
                    @error('hinhanh_file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="tomtat" class="form-label fw-bold">Tóm tắt ngắn</label>
                <textarea class="form-control @error('tomtat') is-invalid @enderror" id="tomtat" name="tomtat" rows="3" placeholder="Nhập tóm tắt bài viết...">{{ old('tomtat') }}</textarea>
                @error('tomtat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="noidung" class="form-label fw-bold">Nội dung chi tiết <span class="text-danger">*</span></label>
                <textarea class="form-control @error('noidung') is-invalid @enderror" id="noidung" name="noidung" rows="8" placeholder="Nhập nội dung đầy đủ bài viết..." required>{{ old('noidung') }}</textarea>
                @error('noidung')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.tin.index') }}" class="btn btn-secondary">Hủy bỏ</a>
                <button type="submit" class="btn btn-primary px-4 fw-bold">💾 Lưu bài viết mới</button>
            </div>
        </form>
    </div>
</div>
@endsection
