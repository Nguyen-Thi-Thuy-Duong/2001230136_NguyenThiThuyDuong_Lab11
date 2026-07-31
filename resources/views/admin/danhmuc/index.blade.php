@extends('admin.layouts.main')
@section('title', 'Danh mục')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Danh mục</h1>
    <a class="btn btn-primary" href="{{ route('admin.danhmuc.create') }}">Thêm danh mục</a>
</div>
<div class="alert alert-info">Chức năng quản lý danh mục sẽ được hoàn thiện chi tiết ở Bài 2.</div>
@endsection
