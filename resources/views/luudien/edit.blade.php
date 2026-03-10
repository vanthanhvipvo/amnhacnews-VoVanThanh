@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>✏️ Chỉnh sửa chuyến lưu diễn</h2>
        <form method="POST" action="{{ route('admin.luudien.update', $luudien) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Ảnh hiện tại --}}
            <div class="mb-3">
                @if ($luudien->image)
                    <img src="{{ asset('storage/' . $luudien->image) }}" class="img-fluid mb-3" style="max-height: 300px;">
                @elseif ($luudien->image_url)
                    <img src="{{ $luudien->image_url }}" class="img-fluid mb-3" style="max-height: 300px;">
                @endif
            </div>

            {{-- Ảnh mới --}}
            <div class="mb-3">
                <label for="image" class="form-label">Chọn ảnh mới (nếu muốn thay đổi):</label>
                <input type="file" name="image" id="image" class="form-control" accept="image/*">
            </div>
            {{-- Hoặc nhập URL ảnh --}}
            <div class="mb-3">
                <label for="image_url" class="form-label">Hoặc nhập URL ảnh:</label>
                <input type="url" name="image_url" id="image_url" class="form-control" value="{{ old('image_url', $luudien->image_url) }}">
            </div>
            <div class="mb-3">
                <label>Preview ảnh URL:</label>
                <div>
                    <img id="image_url_preview" src="{{ old('image_url', $luudien->image_url) }}" alt="Preview ảnh URL" style="max-width: 100%; max-height: 300px; display: block; margin-top: 10px;">
                </div>
            </div>

            <script>
                document.getElementById('image_url').addEventListener('input', function() {
                    var url = this.value;
                    var preview = document.getElementById('image_url_preview');
                    if (url) {
                        preview.src = url;
                        preview.style.display = 'block';
                    } else {
                        preview.src = '';
                        preview.style.display = 'none';
                    }
                });
            </script>

            {{-- Tiêu đề --}}
            <div class="mb-3">
                <label for="title" class="form-label">Tiêu đề chuyến lưu diễn:</label>
                <input type="text" name="title" id="title" class="form-control"
                       value="{{ old('title', $luudien->title) }}" required>
            </div>

            {{-- Mô tả --}}
            <div class="mb-3">
                <label for="description" class="form-label">Mô tả:</label>
                <textarea name="description" id="description" class="form-control" rows="4">{{ old('description', $luudien->description) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Cập nhật</button>
        </form>
    </div>
@endsection
