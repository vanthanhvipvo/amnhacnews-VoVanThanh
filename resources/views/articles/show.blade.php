@extends('layouts.app')

@section('content')
    <h1>{{ $article->title }}</h1>
    <div style="font-weight: 600; color: #555; margin-top: 5px; text-align: right;">
        <span>Lượt xem: {{ $article->views }} 👁️‍🗨️</span> |
        <span>Đăng lúc: {{ $article->created_at->format('H:i d/m/Y') }}</span>
    </div>

    <p>{!! $article->content !!}</p>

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

    <hr style="margin: 30px 0;">

    <h3>Bình luận</h3>

    @auth
        @if (in_array(Auth::user()->role, ['user', 'admin']))
            <form id="comment-form" action="{{ route('comments.store', $article->id) }}" method="POST"
                style="margin-bottom: 20px;">
                @csrf
                <textarea name="content" id="comment-content" rows="3" style="width: 100%; padding: 10px;"
                    placeholder="Viết bình luận..." required></textarea>
                <button type="submit"
                    style="margin-top: 10px; padding: 8px 16px; background-color: #007BFF; color: white; border: none; border-radius: 5px; cursor: pointer;">Gửi
                    bình luận</button>
            </form>
            <div id="comment-success" style="color: green; margin-bottom: 10px; display: none;">Bình luận đã được gửi.</div>
            <script>
                document.getElementById('comment-form').addEventListener('submit', function(e) {
                    e.preventDefault();
                    const form = e.target;
                    const content = document.getElementById('comment-content').value;
                    const token = form.querySelector('input[name="_token"]').value;
                    const url = form.action;

                    fetch(url, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': token,
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                content: content
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                let commentList = document.querySelector('ul.comment-list');
                                if (!commentList) {
                                    commentList = document.createElement('ul');
                                    commentList.classList.add('comment-list');
                                    commentList.style.listStyle = 'none';
                                    commentList.style.padding = '0';
                                    form.insertAdjacentElement('afterend', commentList);
                                }
                                const li = document.createElement('li');
                                li.style.borderBottom = '1px solid #ddd';
                                li.style.padding = '10px 0';
                                li.innerHTML =
                                    `<strong>${data.comment.user_name}</strong> <small style="color: #888;">${data.comment.created_at}</small><p style="margin: 5px 0;">${data.comment.content}</p>`;
                                commentList.prepend(li);
                                document.getElementById('comment-content').value = '';
                                const successMsg = document.getElementById('comment-success');
                                successMsg.style.display = 'block';
                                setTimeout(() => {
                                    successMsg.style.display = 'none';
                                }, 3000);
                            } else {
                                alert('Có lỗi xảy ra khi gửi bình luận.');
                            }
                        })
                        .catch(() => {
                            alert('Có lỗi xảy ra khi gửi bình luận.');
                        });
                });
            </script>
        @else
            <p style="color: red;">Bạn không có quyền gửi bình luận.</p>
        @endif
    @else
        <p><a href="{{ route('login') }}">Đăng nhập</a> để bình luận.</p>
    @endauth

    @if ($comments->isEmpty())
        <p>Chưa có bình luận nào.</p>
    @else
        <ul class="comment-list" style="list-style: none; padding: 0;">
            @foreach ($comments as $comment)
                <li style="border-bottom: 1px solid #ddd; padding: 10px 0; display: flex; align-items: center; gap: 10px;">
                    @if($comment->user && $comment->user->image)
                        <img src="{{ asset('storage/' . $comment->user->image) }}" alt="Avatar" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                    @else
                        <img src="{{ asset('img/icon.png') }}" alt="Avatar" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                    @endif
                    <div>
                        <strong>{{ $comment->user->name }}</strong> <small
                            style="color: #888;">{{ $comment->created_at->diffForHumans() }}</small>
                        <p style="margin: 5px 0;">{{ $comment->content }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif

    <a href="{{ route('articles.index') }}">Quay lại danh sách</a>
@endsection
