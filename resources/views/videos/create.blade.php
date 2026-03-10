@extends('layouts.app')

@section('content')
<div class="container">
    <h2>➕ Thêm video</h2>

    <a href="{{ route('videos.index') }}" class="btn btn-secondary mb-3">Quay lại</a>

    <form method="POST" action="{{ route('admin.videos.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Tiêu đề video:</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Mô tả:</label>
            <textarea name="description" id="description" class="form-control" rows="4">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="video_path" class="form-label">Chọn file video:</label>
            <input type="file" name="video_path" id="video_path" class="form-control" accept="video/*">
        </div>

        <div class="mb-3">
            <label for="video_url" class="form-label">Hoặc nhập URL video:</label>
            <input type="url" name="video_url" id="video_url" class="form-control" value="{{ old('video_url') }}">
        </div>

        <button type="submit" class="btn btn-primary">Lưu</button>
    </form>
</div>
@endsection
