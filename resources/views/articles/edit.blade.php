@extends('layouts.app')

@section('styles')
    <!-- Summernote CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.css" rel="stylesheet">

    <style>
        /* Container form */
        form {
            max-width: 700px;
            margin: 30px auto;
            background: #fff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
            font-weight: 700;
            letter-spacing: 1.2px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #555;
            font-size: 1.05rem;
        }

        input[type="text"],
        select,
        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1.8px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
            box-sizing: border-box;
        }

        input[type="text"]:focus,
        select:focus,
        textarea:focus {
            border-color: #007BFF;
            outline: none;
            box-shadow: 0 0 6px rgba(0, 123, 255, 0.3);
        }

        button[type="submit"] {
            display: block;
            width: 100%;
            padding: 15px;
            margin-top: 25px;
            background: #007BFF;
            border: none;
            border-radius: 7px;
            color: white;
            font-size: 1.2rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 123, 255, 0.4);
        }

        button[type="submit"]:hover {
            background-color: #0056b3;
        }

        .alert-danger {
            max-width: 700px;
            margin: 20px auto;
            background: #f8d7da;
            color: #721c24;
            border-radius: 8px;
            padding: 15px 20px;
            border: 1px solid #f5c6cb;
            box-shadow: 0 3px 8px rgba(197, 69, 79, 0.3);
            font-size: 1rem;
            list-style-type: disc;
        }

        .alert-danger ul {
            margin: 0;
            padding-left: 20px;
        }

        /* Summernote overrides */
        .note-editor.note-frame {
            border-radius: 6px;
            border: 1.5px solid #ddd;
            box-shadow: none;
        }

        /* Image preview styling */
        #image-preview img {
            max-width: 100%;
            display: none;
            border-radius: 6px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            margin-top: 10px;
        }
    </style>
@endsection

@section('content')
    <h1>Cập Nhật Bài Viết</h1>
    <a href="{{ route('trangquantri.index') }}">Quay lại trang quản trị</a>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div>
            <label for="title">Tiêu đề(Sửa hoặc giữ nguyên)</label>
            <input type="text" name="title" id="title" value="{{ old('title', $article->title) }}" required>
        </div>

        <div style="margin-top:20px;">
            <label for="category">Chuyên mục(Sửa hoặc giữ nguyên)</label>
            <select name="category" id="category" required>
                <option value="tin-tuc" {{ old('category', $article->category) == 'tin-tuc' ? 'selected' : '' }}>Tin tức
                </option>
                <option value="am-nhac" {{ old('category', $article->category) == 'am-nhac' ? 'selected' : '' }}>Âm nhạc
                </option>
                <option value="giai-tri" {{ old('category', $article->category) == 'giai-tri' ? 'selected' : '' }}>Giải trí
                </option>
            </select>
        </div>

        <div style="margin-top:20px;">
            <label for="news_type">Loại tin(Sửa hoặc giữ nguyên)</label>
            <select name="news_type" id="news_type" required>
                <option value="trong-nuoc" {{ old('news_type', $article->news_type) == 'trong-nuoc' ? 'selected' : '' }}>
                    Trong nước</option>
                <option value="quoc-te" {{ old('news_type', $article->news_type) == 'quoc-te' ? 'selected' : '' }}>Quốc tế
                </option>
            </select>
        </div>

        <div style="margin-top:20px;">
            <label for="image">Ảnh đại diện (Upload hoặc URL/(Sửa hoặc giữ nguyên))</label>
            <input type="file" name="image" id="image" accept="image/*">
            <input type="text" name="image_url" id="image_url"
                placeholder="{{ $article->image ? 'Giữ nguyên ảnh' : 'Nhập URL ảnh đại diện' }}"
                style="margin-top: 10px; width: 100%; padding: 8px; border-radius: 6px; border: 1px solid #ddd;">
            <div id="image-preview">
                <img src="#" alt="Preview">
            </div>
        </div>

        <script>
            document.getElementById('image_url').addEventListener('input', function() {
                const url = this.value.trim();
                const preview = document.querySelector('#image-preview img');
                if (url) {
                    preview.src = url;
                    preview.style.display = 'block';
                } else {
                    preview.src = '#';
                    preview.style.display = 'none';
                }
            });
        </script>


        <div style="margin-top:20px;">
            <label for="content">Nội dung</label>
            <textarea name="content" id="content" rows="10" required>{{ old('content', $article->content) }}</textarea>
        </div>

        <button type="submit">Cập nhật bài viết</button>
    </form>

    <script>
        document.getElementById('image').addEventListener('change', function(event) {
            const [file] = event.target.files;
            const preview = document.querySelector('#image-preview img');
            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
            } else {
                preview.src = '#';
                preview.style.display = 'none';
            }
        });
    </script>
@endsection

@section('scripts')
    <!-- JQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Summernote JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#content').summernote({
                height: 300,
                placeholder: 'Viết nội dung bài viết của bạn tại đây...',
                toolbar: [
                    ['style', ['style']], // heading, normal
                    ['font', ['bold', 'underline', 'italic', 'strikethrough', 'clear']],
                    ['fontname', ['fontname']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']], // list, align
                    ['height', ['height']], // line height
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']],
                    ['undo', ['undo']],
                    ['redo', ['redo']]
                ],
                fontNames: ['Arial', 'Arial Black', 'Comic Sans MS', 'Courier New', 'Merriweather',
                    'Tahoma', 'Times New Roman', 'Verdana'
                ],
                fontSizes: ['8', '9', '10', '11', '12', '14', '18', '24', '36', '48', '64', '82', '150']
            });
        });
    </script>
@endsection
