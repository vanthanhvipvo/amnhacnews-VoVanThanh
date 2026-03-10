@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Thêm ảnh mới</h2>

        <a href="{{ route('images.index') }}" class="btn btn-secondary mb-3">Quay lại</a>

        <form method="POST" action="{{ route('admin.images.store') }}" enctype="multipart/form-data">
            @csrf

            <div style="margin-top: 20px;">
                <label for="image" style="display: block; font-weight: 600; margin-bottom: 8px;">
                    Ảnh đại diện (Upload hoặc URL)
                </label>
                <input type="file" name="image" id="image" accept="image/*"
                    style="display: block; margin-bottom: 10px;">
                <input type="text" name="image_url" id="image_url" placeholder="Nhập URL ảnh đại diện"
                    style="width: 100%; padding: 8px; border-radius: 6px; border: 1px solid #ddd; margin-bottom: 12px;">
                <div id="image-preview"
                    style="width: 150px; height: 150px; border: 1px solid #ccc; border-radius: 8px; overflow: hidden; display: flex; justify-content: center; align-items: center; background-color: #f9f9f9;">
                    <img src="#" alt="Preview"
                        style="max-width: 100%; max-height: 100%; object-fit: contain; display: none; border-radius: 8px;">
                </div>
            </div>

            <div class="mb-3">
                <label for="content" class="form-label">Mô tả ảnh:</label>
                <textarea name="content" class="form-control" rows="3">{{ old('content') }}</textarea>
            </div>
            <button type="submit" class="btn btn-success">Thêm ảnh</button>
        </form>
    </div>

    <script>
        const imageInput = document.getElementById('image');
        const imageUrlInput = document.getElementById('image_url');
        const preview = document.querySelector('#image-preview img');

        function showPreview(src) {
            if (!src) {
                preview.style.display = 'none';
                preview.src = '#';
                return;
            }
            preview.src = src;
            preview.style.display = 'block';
        }

        // Khi chọn file ảnh
        imageInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const file = this.files[0];
                const reader = new FileReader();
                reader.onload = function(e) {
                    showPreview(e.target.result);
                    // Xóa URL để tránh nhầm lẫn
                    imageUrlInput.value = '';
                };
                reader.readAsDataURL(file);
            } else {
                showPreview(null);
            }
        });

        // Khi nhập URL ảnh
        imageUrlInput.addEventListener('input', function() {
            const url = this.value.trim();
            if (url) {
                showPreview(url);
                // Xóa file input để tránh nhầm lẫn
                imageInput.value = '';
            } else {
                showPreview(null);
            }
        });

        // Thêm xử lý khi ảnh load lỗi, ẩn preview
        preview.onerror = function() {
            preview.style.display = 'none';
            preview.src = '#';
        };
    </script>
@endsection
