@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h2 class="mb-3">🎥 Thư viện video</h2>

        @auth
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.videos.create') }}" class="btn btn-primary mb-3">➕ Thêm video mới</a>
            @endif
        @endauth

        <form method="GET" class="mb-4">
            <input type="text" name="keyword" class="form-control" placeholder="🔍 Tìm video..."
                value="{{ request('keyword') }}">
        </form>

        <div class="container">
            @forelse ($videos as $video)
                <div class="row mb-4 align-items-center" style="border: 1px solid #ddd; border-radius: 8px; padding: 15px;">
                    <div class="col-md-6">
                        {{-- Video Upload --}}
                        @if ($video->video_path)
                            <div class="ratio ratio-16x9 mb-3">
                                <video controls style="width: 100%; height: 100%; border-radius: 8px; object-fit: cover;">
                                    <source src="{{ asset('storage/' . $video->video_path) }}" type="video/mp4">
                                    Trình duyệt không hỗ trợ video.
                                </video>
                            </div>
                            {{-- Video từ URL --}}
                        @elseif ($video->video_url)
                            @php
                                preg_match(
                                    '/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^\&\?\/]+)/',
                                    $video->video_url,
                                    $matches,
                                );
                                $youtubeId = $matches[1] ?? null;
                            @endphp

                            @if ($youtubeId)
                                <div class="ratio ratio-16x9 mb-3">
                                    <iframe src="https://www.youtube.com/embed/{{ $youtubeId }}" frameborder="0"
                                        allowfullscreen></iframe>
                                </div>
                            @else
                                <div class="ratio ratio-16x9 mb-3">
                                    <video controls
                                        style="width: 100%; height: 100%; border-radius: 8px; object-fit: cover;">
                                        <source src="{{ $video->video_url }}" type="video/mp4">
                                        Trình duyệt không hỗ trợ video.
                                    </video>
                                </div>
                            @endif
                        @else
                            <p class="text-center text-muted">Không có video</p>
                        @endif
                    </div>

                    <div class="col-md-6">

                        <h5>{{ $video->title }}</h5>
                        <p style="white-space: pre-wrap;">{{ $video->description }}</p>
                        <div style="font-weight: 600; color: #555; margin-top: 5px;">
                            <span>Đăng lúc: {{ $video->created_at ? $video->created_at->format('H:i d/m/Y') : '' }}</span>
                        </div>
                    </div>
                </div>

            @empty
                <p>Không tìm thấy video nào.</p>
            @endforelse
        </div>

        {{-- Phân trang --}}
        @if (method_exists($videos, 'links'))
            <div class="mt-3">
                {{ $videos->withQueryString()->links() }}
            </div>
        @endif
    </div>
@endsection
