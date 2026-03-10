@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>{{ $luudien->title }}</h2>
        <div style="font-weight: 600; color: #555; margin-top: 5px; text-align: right;">
            <span>Lượt xem: {{ $luudien->views ?? 0 }} 👁️‍🗨️</span> |
            <span>Đăng lúc: {{ $luudien->created_at ? $luudien->created_at->format('H:i d/m/Y') : '' }}</span>
        </div>
        @if ($luudien->image)
            <div class="text-center">
                <img src="{{ asset('storage/' . $luudien->image) }}" alt="{{ $luudien->title }}" class="img-fluid mb-3"
                    style="max-height: 400px;">
            </div>
        @endif

        <p>{{ $luudien->description }}</p>

        <hr style="margin: 20px 0; border-color: #888; border-width: 2px;" />

        @if (isset($relatedArticles) && count($relatedArticles) > 0)
            <h3>Tin liên quan</h3>
            <ul>
                @foreach ($relatedArticles as $item)
                    <li>
                        <a href="{{ $item->url }}" style="text-decoration: none; color: inherit;">
                            {{ $item->title }}
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif

        <a href="{{ route('luudien.index') }}" class="btn btn-secondary">Quay lại danh sách</a>
    </div>
@endsection
