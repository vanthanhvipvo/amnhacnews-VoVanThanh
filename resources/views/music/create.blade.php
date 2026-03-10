@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Thêm bài hát mới</h2>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('music.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Danh mục --}}
            <div class="mb-3">
                <label for="category" class="form-label">Danh mục</label>
                <select name="category" id="category" class="form-select" required>
                    <option value="">Chọn danh mục</option>
                    <option value="singer" {{ old('category') == 'singer' ? 'selected' : '' }}>Ca sĩ</option>
                    <option value="composer" {{ old('category') == 'composer' ? 'selected' : '' }}>Nhạc sĩ</option>
                </select>
            </div>

            {{-- Phần chọn hoặc tạo Ca sĩ --}}
            <div class="mb-3" id="singer-section" style="display: none;">
                <label>Chọn ca sĩ</label>
                <select name="singer_id" id="singer_id" class="form-select">
                    <option value="">Chọn ca sĩ</option>
                    @foreach ($singers as $singer)
                        <option value="{{ $singer->id }}" {{ old('singer_id') == $singer->id ? 'selected' : '' }}>
                            {{ $singer->name }}
                        </option>
                    @endforeach
                </select>

                <label class="mt-2">Hoặc tên ca sĩ mới</label>
                <input type="text" name="singer_new" class="form-control" value="{{ old('singer_new') }}">

                {{-- Upload hoặc URL ảnh --}}
                <label class="mt-2">Ảnh ca sĩ (upload)</label>
                <input type="file" name="singer_image" accept="image/*" onchange="previewImage(this, 'singer_preview')">

                <label class="mt-2">Hoặc URL ảnh ca sĩ</label>
                <input type="url" name="singer_image_url" value="{{ old('singer_image_url') }}" class="form-control"
                    placeholder="https://..." oninput="previewUrl(this.value, 'singer_preview')">

                <img id="singer_preview" style="max-width: 200px; display: none;" alt="Preview ảnh ca sĩ">
            </div>

            {{-- Phần chọn hoặc tạo Nhạc sĩ --}}
            <div class="mb-3" id="composer-section" style="display: none;">
                <label>Chọn nhạc sĩ</label>
                <select name="composer_id" id="composer_id" class="form-select">
                    <option value="">Chọn nhạc sĩ</option>
                    @foreach ($composers as $composer)
                        <option value="{{ $composer->id }}" {{ old('composer_id') == $composer->id ? 'selected' : '' }}>
                            {{ $composer->name }}
                        </option>
                    @endforeach
                </select>

                <label class="mt-2">Hoặc tên nhạc sĩ mới</label>
                <input type="text" name="composer_new" class="form-control" value="{{ old('composer_new') }}">

                {{-- Upload hoặc URL ảnh --}}
                <label class="mt-2">Ảnh nhạc sĩ (upload)</label>
                <input type="file" name="composer_image" accept="image/*"
                    onchange="previewImage(this, 'composer_preview')">

                <label class="mt-2">Hoặc URL ảnh nhạc sĩ</label>
                <input type="url" name="composer_image_url" value="{{ old('composer_image_url') }}"
                    class="form-control" placeholder="https://..." oninput="previewUrl(this.value, 'composer_preview')">

                <img id="composer_preview" style="max-width: 200px; display: none;" alt="Preview ảnh nhạc sĩ">
            </div>

            {{-- Tên bài hát --}}
            <div class="mb-3">
                <label for="name" class="form-label">Tên bài hát</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}"
                    required>
            </div>

            {{-- Album --}}
            <div class="mb-3">
                <label>Chọn album có sẵn</label>
                <select name="album_existing" id="album_existing" class="form-select">
                    <option value="">Chọn album</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Hoặc tạo album mới</label>
                <input type="text" name="album_new" class="form-control" value="{{ old('album_new') }}">
            </div>

            {{-- File MP3 --}}
            <div class="mb-3">
                <label>File MP3 (upload)</label>
                <input type="file" name="mp3_file" class="form-control" accept=".mp3">
            </div>

            <div class="mb-3">
                <label>Hoặc URL MP3</label>
                <input type="url" name="mp3_url" class="form-control" value="{{ old('mp3_url') }}">
            </div>

            <button type="submit" class="btn btn-primary">Thêm bài hát</button>
        </form>
    </div>

    {{-- JavaScript --}}
    <script>
        function previewImage(input, targetId) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById(targetId);
                img.src = e.target.result;
                img.style.display = 'block';
            };
            if (input.files[0]) reader.readAsDataURL(input.files[0]);
        }

        function previewUrl(url, targetId) {
            const img = document.getElementById(targetId);
            if (url) {
                img.src = url;
                img.style.display = 'block';
            } else {
                img.style.display = 'none';
            }
        }

        document.getElementById('category').addEventListener('change', function() {
            const category = this.value;
            document.getElementById('singer-section').style.display = category === 'singer' ? 'block' : 'none';
            document.getElementById('composer-section').style.display = category === 'composer' ? 'block' : 'none';
            document.getElementById('album_existing').innerHTML = '<option value="">Chọn album</option>';
        });

        document.getElementById('singer_id').addEventListener('change', function() {
            fetchAlbums('singer', this.value);
        });

        document.getElementById('composer_id').addEventListener('change', function() {
            fetchAlbums('composer', this.value);
        });

        function fetchAlbums(type, id) {
            if (!id) return;
            fetch(`/music/albums?category=${type}&id=${id}`)
                .then(res => res.json())
                .then(albums => {
                    const select = document.getElementById('album_existing');
                    select.innerHTML = '<option value="">Chọn album</option>';
                    albums.forEach(album => {
                        const option = document.createElement('option');
                        option.value = album.id;
                        option.textContent = album.title;
                        select.appendChild(option);
                    });
                });
        }

        // Hiển thị lại phần đã chọn nếu có old input
        window.addEventListener('DOMContentLoaded', () => {
            const category = document.getElementById('category').value;
            if (category === 'singer') {
                document.getElementById('singer-section').style.display = 'block';
                if (document.getElementById('singer_id').value) {
                    fetchAlbums('singer', document.getElementById('singer_id').value);
                }
            } else if (category === 'composer') {
                document.getElementById('composer-section').style.display = 'block';
                if (document.getElementById('composer_id').value) {
                    fetchAlbums('composer', document.getElementById('composer_id').value);
                }
            }
        });
    </script>
@endsection
