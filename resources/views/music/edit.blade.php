@extends('layouts.app')

@section('content')
    <style>
        .container {
            max-width: 600px;
            margin: 40px auto;
            background: #fff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.15);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: 700;
            color: #1a73e8;
            text-transform: uppercase;
            letter-spacing: 1.3px;
        }

        form>div {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #555;
            font-size: 15px;
        }

        input[type="text"],
        input[type="url"],
        input[type="file"] {
            width: 100%;
            padding: 10px 14px;
            font-size: 16px;
            border: 2px solid #ddd;
            border-radius: 8px;
            transition: border-color 0.3s ease;
            box-sizing: border-box;
            font-family: inherit;
        }

        input[type="text"]:focus,
        input[type="url"]:focus,
        input[type="file"]:focus {
            border-color: #1a73e8;
            outline: none;
            box-shadow: 0 0 8px rgba(26, 115, 232, 0.3);
        }

        .error-message {
            margin-top: 6px;
            color: #e53e3e;
            font-size: 13px;
            font-weight: 600;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        button[type="submit"] {
            width: 100%;
            padding: 14px 0;
            background-color: #1a73e8;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 700;
            color: #fff;
            cursor: pointer;
            transition: background-color 0.3s ease;
            box-shadow: 0 6px 15px rgba(26, 115, 232, 0.4);
        }

        button[type="submit"]:hover {
            background-color: #155ab6;
            box-shadow: 0 8px 20px rgba(21, 90, 182, 0.6);
        }

        a {
            color: #1a73e8;
            font-weight: 600;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        p {
            margin-top: 8px;
            font-size: 14px;
            color: #444;
        }
    </style>

    <div class="container">
        <h2>Chỉnh sửa bài hát</h2>

        {{-- Form cần thêm enctype để hỗ trợ upload file --}}
        <form action="{{ route('admin.music.update', $music->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @if ($music->album->singer)
                <div>
                    <label for="singer">Ca sĩ:</label>
                    <input type="text" id="singer" name="singer"
                        value="{{ old('singer', $music->album->singer->name) }}">
                    @error('singer')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                    <label for="singer_image">Ảnh ca sĩ (upload file):</label>
                    <input type="file" id="singer_image" name="singer_image" accept="image/*" onchange="previewImage(this, 'singer_image_preview')">
                    @error('singer_image')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                    <label for="singer_image_url">Hoặc URL ảnh ca sĩ:</label>
                    <input type="url" id="singer_image_url" name="singer_image_url"
                        value="{{ old('singer_image_url', $music->album->singer->image ?? '') }}"
                        placeholder="https://example.com/singer.jpg" oninput="previewUrl(this.value, 'singer_image_preview')">
                    @error('singer_image_url')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                    @if (!empty($music->album->singer->image))
                        <p>Ảnh ca sĩ hiện tại:</p>
                        <img id="singer_image_preview" src="{{ $music->album->singer->image }}" alt="Ảnh ca sĩ" style="max-width: 200px; display: block;">
                    @else
                        <img id="singer_image_preview" alt="Preview ảnh ca sĩ" style="max-width: 200px; display: none;">
                    @endif
                </div>
            @else
                <div>
                    <label for="composer">Nhạc sĩ:</label>
                    <input type="text" id="composer" name="composer"
                        value="{{ old('composer', $music->album->composer->name ?? '') }}">
                    @error('composer')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                    <label for="composer_image">Ảnh nhạc sĩ (upload file):</label>
                    <input type="file" id="composer_image" name="composer_image" accept="image/*" onchange="previewImage(this, 'composer_image_preview')">
                    @error('composer_image')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                    <label for="composer_image_url">Hoặc URL ảnh nhạc sĩ:</label>
                    <input type="url" id="composer_image_url" name="composer_image_url"
                        value="{{ old('composer_image_url', $music->album->composer->image ?? '') }}"
                        placeholder="https://example.com/composer.jpg" oninput="previewUrl(this.value, 'composer_image_preview')">
                    @error('composer_image_url')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                    @if (!empty($music->album->composer->image))
                        <p>Ảnh nhạc sĩ hiện tại:</p>
                        <img id="composer_image_preview" src="{{ $music->album->composer->image }}" alt="Ảnh nhạc sĩ" style="max-width: 200px; display: block;">
                    @else
                        <img id="composer_image_preview" alt="Preview ảnh nhạc sĩ" style="max-width: 200px; display: none;">
                    @endif
                </div>
            @endif


            <script>
                function previewImage(input, imgId) {
                    const file = input.files[0];
                    const preview = document.getElementById(imgId);
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            preview.src = e.target.result;
                            preview.style.display = 'block';
                        };
                        reader.readAsDataURL(file);
                    } else {
                        preview.src = '';
                        preview.style.display = 'none';
                    }
                }

                function previewUrl(url, imgId) {
                    const preview = document.getElementById(imgId);
                    if (url) {
                        preview.src = url;
                        preview.style.display = 'block';
                    } else {
                        preview.src = '';
                        preview.style.display = 'none';
                    }
                }
            </script>

            <div>
                <label for="album">Album:</label>
                <input type="text" id="album" name="album" value="{{ old('album', $music->album->title ?? '') }}">
                @error('album')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            {{-- Tiêu đề video nếu có --}}
            <div class="mb-3">
                <label for="title">Tên bài hát:</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $music->title) }}"
                    required>
            </div>

            {{-- Nhập file mp3 từ máy tính --}}
            <div>
                <label for="music_file">Upload file nhạc (mp3):</label>
                <input type="file" id="music_file" name="music_file" accept=".mp3,audio/*">
                @error('music_file')
                    <div class="error-message">{{ $message }}</div>
                @enderror

                {{-- Hiển thị tên file nhạc hiện tại nếu có --}}
                @if (!empty($music->mp3_path))
                    <p>File nhạc hiện tại: <a href="{{ asset('storage/' . $music->mp3_path) }}" target="_blank">Nghe
                            thử</a></p>
                @endif
            </div>

            {{-- Nhập URL mp3 --}}
            {{-- <div>
                <label for="music_url">Hoặc nhập URL nhạc (mp3):</label>
                <input type="url" id="music_url" name="music_url"
                    value="{{ old('music_url', $music->music_url ?? '') }}" placeholder="https://example.com/song.mp3">
                @error('music_url')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div> --}}

            <button type="submit">Lưu</button>
        </form>
    </div>
@endsection
