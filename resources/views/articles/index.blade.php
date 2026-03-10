@extends('layouts.app')

@section('content')
    <form id="searchForm" action="{{ route('articles.index') }}" method="GET" class="mb-4">
        <input type="text" name="keyword" id="searchInput" class="form-control" placeholder="🔍 Tìm bài viết theo tiêu đề hoặc mô tả..."
            value="{{ request('keyword') }}">
    </form>
    <h1>Danh sách bài viết</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Chỉ admin mới thấy nút Tạo bài viết --}}
    @auth
        @if (Auth::user()->role === 'admin')
            <a href="{{ route('admin.articles.create') }}" class="btn btn-primary mb-3">Tạo bài viết mới</a>
        @endif
    @endauth

    <div id="articlesListContainer">
        @include('articles._articles_list')
    </div>

    <script>
        // Debounce function to limit the rate of AJAX requests
        function debounce(func, wait) {
            let timeout;

            return function(...args) {
                clearTimeout(timeout);
                timeout = setTimeout(() => func.apply(this, args), wait);
            };
        }

        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const articlesListContainer = document.getElementById('articlesListContainer');

            const fetchResults = debounce(function() {
                const keyword = searchInput.value;

                fetch(`{{ route('articles.index') }}?keyword=${encodeURIComponent(keyword)}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.text())
                .then(html => {
                    articlesListContainer.innerHTML = html;
                })
                .catch(error => {
                    console.error('Error fetching search results:', error);
                });
            }, 500); // 500ms debounce delay

            searchInput.addEventListener('input', fetchResults);
        });
    </script>
@endsection
