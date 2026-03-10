@extends('layouts.app')

@section('content')
<div class="container">
    <h2>➕ Thêm chuyến lưu diễn</h2>

    <a href="{{ route('luudien.index') }}" class="btn btn-secondary mb-3">Quay lại</a>

    <form method="POST" action="{{ route('admin.luudien.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Tiêu đề chuyến lưu diễn:</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Mô tả:</label>
            <textarea name="description" id="description" class="form-control" rows="4">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Chọn ảnh:</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
        </div>

        <div class="mb-3">
            <label for="image_url" class="form-label">Hoặc nhập URL ảnh:</label>
            <input type="url" name="image_url" id="image_url" class="form-control" value="{{ old('image_url') }}">
        </div>

        <button type="submit" class="btn btn-primary">Lưu</button>
    </form>
</div>
@endsection
