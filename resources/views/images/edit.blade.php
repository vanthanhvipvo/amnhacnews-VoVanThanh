@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Chỉnh sửa ảnh</h2>
        <form method="POST" action="{{ route('admin.images.update', $image) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <img src="{{ asset('storage/' . $image->image_path) }}" class="img-fluid mb-3" style="max-height: 300px;">
            </div>
            <div class="mb-3">
                <label for="content" class="form-label">Mô tả ảnh:</label>
                <textarea name="content" class="form-control" rows="3">{{ old('content', $image->content) }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Cập nhật</button>
        </form>
    </div>
@endsection
