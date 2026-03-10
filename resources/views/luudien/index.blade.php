@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-3">🎤 Chuyến lưu diễn</h2>

        @auth
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.luudien.create') }}" class="btn btn-primary mb-3">➕ Thêm chuyến lưu diễn</a>
            @endif
        @endauth

        <ul class="list-group">
            @forelse ($luudiens as $luudien)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <a href="{{ route('luudien.show', $luudien) }}">{{ $luudien->title }}</a>
                    @if (auth()->check() && auth()->user()->role === 'admin')
                        {{-- <div>
                            <a href="{{ route('admin.luudien.edit', $luudien) }}" class="btn btn-sm btn-warning">✏️ Sửa</a>
                            <form action="{{ route('admin.luudien.destroy', $luudien) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Bạn có chắc chắn muốn xóa?')">Xóa</button>
                            </form>
                        </div> --}}
                    @endif
                </li>
            @empty
                <p>Không tìm thấy chuyến lưu diễn nào.</p>
            @endforelse
        </ul>

        {{-- Phân trang --}}
        @if (method_exists($luudiens, 'links'))
            <div class="mt-3">
                {{ $luudiens->withQueryString()->links() }}
            </div>
        @endif
    </div>
@endsection
