@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Chỉnh sửa video</h2>
        <form method="POST" action="{{ route('admin.videos.update', $video) }}">
            @csrf
            @method('PUT')

            {{-- Tiêu đề video nếu có --}}
            <div class="mb-3">
                <label for="title">Tiêu đề video:</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $video->title) }}" required>
            </div>

            {{-- URL video --}}
            <div class="mb-3">
                <label for="video_url">URL video (Youtube, mp4,...):</label>
                <input type="text" name="video_url" id="video_url" class="form-control"
                    value="{{ old('video_url', $video->video_url) }}" placeholder="https://...">
            </div>

            {{-- Preview --}}
            <div class="mb-3">
                @if ($video->video_path)
                    <video controls class="img-fluid mb-3"
                        style="max-height: 300px; width: 100%; max-width: 600px; border-radius: 8px;">
                        <source src="{{ asset('storage/' . $video->video_path) }}" type="video/mp4">
                        Trình duyệt của bạn không hỗ trợ video.
                    </video>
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
                        <div style="width: 100%; max-width: 600px; height: 338px; margin-bottom: 1rem;">
                            <iframe width="100%" height="100%" src="https://www.youtube.com/embed/{{ $youtubeId }}"
                                frameborder="0" allowfullscreen></iframe>
                        </div>
                    @else
                        <video controls class="img-fluid mb-3"
                            style="max-height: 300px; width: 100%; max-width: 600px; border-radius: 8px;">
                            <source src="{{ $video->video_url }}" type="video/mp4">
                            Trình duyệt của bạn không hỗ trợ video.
                        </video>
                    @endif
                @endif
            </div>

            {{-- Mô tả --}}
            <div class="mb-3">
                <label for="description" class="form-label">Mô tả video:</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $video->description) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Cập nhật</button>
        </form>
    </div>
@endsection
