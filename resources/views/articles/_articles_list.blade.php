@if ($articles->count())
    <ul class="list-group mb-3">
        @foreach ($articles as $article)
            <li class="list-group-item d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    @if ($article->image)
                        <img src="{{ Str::startsWith($article->image, ['http://', 'https://']) ? $article->image : asset('storage/' . $article->image) }}"
                            alt="Thumbnail"
                            style="width: 150px; height: 150px; object-fit: cover; margin-right: 15px; border-radius: 6px;">
                    @else
                        <div
                            style="width: 150px; height: 150px; background-color: #ddd; margin-right: 15px; border-radius: 6px;">
                        </div>
                    @endif
                    <a href="{{ route('articles.show', $article) }}"
                        style="text-decoration: none; color: inherit;">{{ $article->title }}</a>
                </div>

            </li>
        @endforeach
    </ul>

    {{-- Phân trang --}}
    <div>
        {{ $articles->links() }}
    </div>
@else
    @if (request('keyword'))
        <p>Không tìm thấy bài viết phù hợp với từ khóa <em>"{{ request('keyword') }}"</em>.</p>
    @else
        <p>Chưa có bài viết nào.</p>
    @endif
@endif
