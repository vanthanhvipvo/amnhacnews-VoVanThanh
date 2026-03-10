@extends('layouts.app')

@section('content')
    <style>
        .floating-box {
            border: 1px solid #ccc;
            padding: 16px;
            background: white;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .scrollable-section {
            max-height: 600px;
            /* Hoặc bạn chỉnh thành 400px, 800px tùy thiết kế */
            overflow-y: auto;
            padding-right: 10px;
            /* Để không che mất nội dung khi có scrollbar */
        }

        .person-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            list-style: none;
            padding-left: 0;
        }

        .person-grid li {
            flex: 0 0 22%;
            min-width: 180px;
            text-align: center;
        }

        .person-grid img {
            width: 140px;
            height: 140px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 8px;
        }

        .album-list,
        .song-list {
            margin-top: 10px;
            padding-left: 20px;
        }
    </style>

    <div class="container">
        <h2>Danh sách Ca sĩ và Nhạc sĩ</h2>

        @if (auth()->user() && auth()->user()->role === 'admin')
            <a href="{{ route('music.create') }}" class="btn btn-primary mb-3">➕ Thêm bài hát</a>
        @endif

        {{-- Ca sĩ --}}
        <div class="floating-box">
            <h3>Ca sĩ</h3>

            <div class="scrollable-section">

                <ul>
                    @foreach ($singers as $singer)
                        <li>
                            <button class="btn btn-link toggle-singer" data-target="singer-{{ $singer->id }}">
                                @if (!empty($singer->image))
                                    <img src="{{ Str::startsWith($singer->image, ['http://', 'https://']) ? $singer->image : asset('storage/' . $singer->image) }}"
                                        alt="Ảnh ca sĩ"
                                        style="width: 120px; height: 120px; object-fit: cover; border-radius: 50%; margin-right: 8px; vertical-align: middle;">
                                @endif
                                🎤 {{ $singer->name }}
                            </button>
                            <ul id="singer-{{ $singer->id }}" class="album-list" style="display: none;">
                                @foreach ($singer->albums as $album)
                                    <li>
                                        <button class="btn btn-sm btn-outline-secondary toggle-album"
                                            data-target="album-{{ $album->id }}">
                                            💿Album: {{ $album->title }}
                                        </button>
                                        <ul id="album-{{ $album->id }}" class="song-list" style="display: none;">
                                            @foreach ($album->songs as $song)
                                                <li class="mb-3 p-2 border rounded bg-light">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>🎵 <strong>{{ $song->title }}</strong></div>
                                                        @if ($song->mp3_url || $song->mp3_path)
                                                            <button class="btn btn-sm btn-success"
                                                                onclick="playSong(this, {{ $song->id }})">
                                                                ▶️ Nghe
                                                            </button>
                                                        @endif
                                                    </div>
                                                    @if ($song->mp3_url || $song->mp3_path)
                                                        <audio style="display:none; width: 100%; margin-top: 8px;" controls
                                                            preload="none" id="audio-{{ $song->id }}">
                                                            <source
                                                                src="{{ $song->mp3_url ?: asset('storage/' . $song->mp3_path) }}"
                                                                type="audio/mpeg">
                                                            Trình duyệt không hỗ trợ audio.
                                                        </audio>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <hr style="margin: 20px 0; border-color: #888; border-width: 2px;" />

        {{-- Nhạc sĩ --}}
        <div class="floating-box">
            <h3 class="mt-4">Nhạc sĩ</h3>

            <div class="scrollable-section">

                <ul>
                    @foreach ($composers as $composer)
                        <li>
                            <button class="btn btn-link toggle-singer" data-target="composer-{{ $composer->id }}">
                                @if (!empty($composer->image))
                                    <img src="{{ Str::startsWith($composer->image, ['http://', 'https://']) ? $composer->image : asset('storage/' . $composer->image) }}"
                                        alt="Ảnh nhạc sĩ"
                                        style="width: 120px; height: 120px; object-fit: cover; border-radius: 50%; margin-right: 8px; vertical-align: middle;">
                                @endif
                                📝 {{ $composer->name }}
                            </button>
                            <ul id="composer-{{ $composer->id }}" class="album-list" style="display: none;">
                                @foreach ($composer->albums as $album)
                                    <li>
                                        <button class="btn btn-sm btn-outline-secondary toggle-album"
                                            data-target="album-{{ $album->id }}">
                                            💿Album: {{ $album->title }}
                                        </button>
                                        <ul id="album-{{ $album->id }}" class="song-list" style="display: none;">
                                            @foreach ($album->songs as $song)
                                                <li class="mb-3 p-2 border rounded bg-light">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>🎵 <strong>{{ $song->title }}</strong></div>
                                                        @if ($song->mp3_url || $song->mp3_path)
                                                            <button class="btn btn-sm btn-success"
                                                                onclick="playSong(this, {{ $song->id }})">
                                                                ▶️ Nghe
                                                            </button>
                                                        @endif
                                                    </div>
                                                    @if ($song->mp3_url || $song->mp3_path)
                                                        <audio style="display:none; width: 100%; margin-top: 8px;" controls
                                                            preload="none" id="audio-{{ $song->id }}">
                                                            <source
                                                                src="{{ $song->mp3_url ?: asset('storage/' . $song->mp3_path) }}"
                                                                type="audio/mpeg">
                                                            Trình duyệt không hỗ trợ audio.
                                                        </audio>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <script>
        // Mở/tắt danh sách album theo ca sĩ/nhạc sĩ
        document.querySelectorAll('.toggle-singer').forEach(btn => {
            btn.addEventListener('click', function() {
                const target = document.getElementById(this.dataset.target);
                if (target) target.style.display = target.style.display === 'none' ? 'block' : 'none';
            });
        });

        // Mở/tắt danh sách bài hát theo album
        document.querySelectorAll('.toggle-album').forEach(btn => {
            btn.addEventListener('click', function() {
                const target = document.getElementById(this.dataset.target);
                if (target) target.style.display = target.style.display === 'none' ? 'block' : 'none';
            });
        });

        // Phát nhạc
        function playSong(button, songId) {
            const audio = document.getElementById('audio-' + songId);

            // Dừng tất cả audio khác
            document.querySelectorAll('audio').forEach(a => {
                if (a.id !== 'audio-' + songId) {
                    a.pause();
                    a.style.display = 'none';
                    const btn = a.previousElementSibling?.querySelector('button');
                    if (btn && btn.textContent.includes('⏸️')) {
                        btn.textContent = '▶️ Nghe';
                    }
                }
            });

            if (audio) {
                if (audio.paused) {
                    audio.style.display = 'block';
                    audio.play();
                    button.textContent = '⏸️ Dừng';
                } else {
                    audio.pause();
                    audio.style.display = 'none';
                    button.textContent = '▶️ Nghe';
                }
            }
        }

        // Xử lý preview ảnh khi nhập URL hoặc chọn file
        function setupImageInput(urlInputId, fileInputId, previewId) {
            const urlInput = document.getElementById(urlInputId);
            const fileInput = document.getElementById(fileInputId);
            const previewImg = document.getElementById(previewId);

            urlInput?.addEventListener('input', () => {
                if (urlInput.value.trim()) {
                    previewImg.src = urlInput.value.trim();
                    previewImg.style.display = 'inline-block';
                } else {
                    previewImg.style.display = 'none';
                }
            });

            fileInput?.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (file) {
                    previewImg.src = URL.createObjectURL(file);
                    previewImg.style.display = 'inline-block';
                } else {
                    previewImg.style.display = 'none';
                }
            });
        }

        setupImageInput('singer-image-url', 'singer-image-file', 'singer-image-preview');
        setupImageInput('composer-image-url', 'composer-image-file', 'composer-image-preview');
    </script>
@endsection
