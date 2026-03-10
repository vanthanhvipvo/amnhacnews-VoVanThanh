@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-3">📸 Thư viện ảnh</h2>

        @auth
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.images.create') }}" class="btn btn-primary mb-3">➕ Thêm ảnh mới</a>
            @endif
        @endauth

        <div class="row g-3">
            @forelse ($images as $image)
                <div class="col-6">
                    <div class="card h-100 d-flex flex-column">
                        <div
                            style="height: 200px; background-color: #f0f0f0; display: flex; justify-content: center; align-items: center; overflow: hidden;">
                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="Ảnh"
                                style="max-width: 100%; max-height: 100%; object-fit: contain;">
                        </div>
                        <div class="card-body d-flex flex-column justify-content-between flex-grow-1">
                            <p class="card-text mb-2"
                                style="overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical;">
                                {{ $image->content }}
                            </p>
                            <div style="font-weight: 600; color: #555; margin-top: 5px;">
                                <span>Đăng lúc:
                                    {{ $image->created_at ? $image->created_at->format('H:i d/m/Y') : '' }}</span>
                            </div>
                            {{-- @if (auth()->check() && auth()->user()->role === 'admin')
                                <a href="{{ route('admin.images.edit', $image) }}"
                                    class="btn btn-sm btn-warning mt-auto">Sửa</a>
                            @endif --}}
                        </div>
                    </div>
                </div>
            @empty
                <p>Không tìm thấy ảnh nào.</p>
            @endforelse
        </div>

        {{-- Phân trang --}}
        @if (method_exists($images, 'links'))
            <div class="mt-3">
                {{ $images->withQueryString()->links() }}
            </div>
        @endif
    </div>
@endsection
