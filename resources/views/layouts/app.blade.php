<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Tin Tức Âm Nhạc</title>
    <link rel="icon" href="{{ asset('img/icon.png') }}" type="image/png">


    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/taikhoan.css') }}" />
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">



    @yield('styles')

    <style>
        /* Ẩn phần ảnh mặc định */
        #imageSection {
            display: none;
            margin-top: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        /* Ẩn các image-item khi tìm không khớp */
        .hidden {
            display: none !important;
        }

        /* Style cho các link bài viết khi hover */
        .sidebar-left ul li a:hover,
        .list-group-item a:hover {
            color: #f7444e;
            text-decoration: none;
            font-weight: 600;
            text-shadow: 0 0 5px rgba(0, 86, 179, 0.5);
        }

        #imageSection .image-item {
            width: 150px;
            flex-shrink: 0;
            text-align: center;
        }

        #imageSection .image-item img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            display: block;
            border-radius: 8px;
        }

        #imageSection .image-item p {
            margin-top: 8px;
            font-size: 0.9rem;
            color: #999999;
            word-wrap: break-word;
            font-style: italic;
        }
    </style>
</head>

<body>
    <img src="https://tranhdecors.com/wp-content/uploads/2025/03/Tranh-co-dong-Hoang-Sa-Truong-Sa-la-cua-Viet-Nam.jpg"
        alt="Hoàng Sa - Trường Sa" style="width: 100%; height: auto; display: block;" />

    <div class="navbar">
        <div class="logo" style="display: flex; align-items: center; gap: 10px;">
            <img src="{{ asset('img/logo.png') }}" alt="Logo" style="height: 50px;" />
            <p>Âm Nhạc News</p>
        </div>

        <div class="menu">
            <div onclick="window.location='{{ route('articles.index') }}'"><i class="fa-solid fa-house"></i></div>
            <div class="tin-tuc">Tin Tức
                <div class="dropdown">
                    <div onclick="window.location='{{ route('articles.index') }}'"
                        style="cursor:pointer; color:#5a9dbe; text-decoration: none;">Tin mới nhất</div>
                    <div onclick="window.location='{{ route('articles.popular') }}'"
                        style="cursor:pointer; color:#78bcc4; text-decoration: none;">Tin hot nhất</div>
                    <div onclick="window.location='{{ route('articles.local') }}'"
                        style="cursor:pointer; color:#78bcc4; text-decoration: none;">Tin trong nước</div>
                    <div onclick="window.location='{{ route('articles.international') }}'"
                        style="cursor:pointer; color:#78bcc4; text-decoration: none;">Tin quốc tế</div>
                </div>
            </div>
            <div><a href="{{ route('images.index') }}"
                    style="cursor:pointer; text-decoration: none; color: inherit;">Ảnh</a></div>
            <div><a href="{{ route('videos.index') }}"
                    style="cursor:pointer; text-decoration: none; color: inherit;">Video</a></div>
            <div><a href="{{ route('music.index') }}" style="cursor:pointer; text-decoration: none; color: inherit;">Âm
                    Nhạc</a></div>
            <div><a href="{{ route('luudien.index') }}"
                    style="cursor:pointer; text-decoration: none; color: inherit;">Lưu Diễn</a></div>
            @php
                $user = \Illuminate\Support\Facades\Auth::user();
            @endphp

            @if ($user && in_array($user->role, ['user', 'admin']))
                <div><a href="{{ route('trangquantri.index') }}"
                        style="cursor:pointer; text-decoration: none; color: inherit;">Trang Quản Trị</a></div>
            @endif
        </div>

        <div class="auth" style="display: flex; align-items: center; gap: 10px;">
            @if (Auth::check())
                <div style="display: flex; align-items: center; gap: 10px;">
                    <a href="{{ route('trangquantri.index') }}"
                        style="cursor:pointer; text-decoration: none; color: inherit;">
                        <span>Xin chào, {{ Auth::user()->name }} @if (Auth::user()->role === 'admin')
                                (admin)
                            @endif
                        </span>
                        @if (Auth::user()->image)
                            <img src="{{ asset('storage/' . Auth::user()->image) }}" alt="Avatar"
                                style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                        @else
                            <img src="{{ asset('img/avatar.png') }}" alt="Avatar"
                                style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                        @endif
                    </a>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        style="padding: 8px 16px; font-size: 1rem; border-radius: 6px; box-shadow: 0 2px 6px rgba(0,0,0,0.15);"><i
                            class="fa-solid fa-right-from-bracket"></i> Đăng
                        Xuất </button>
                </form>
            @else
                <button onclick="window.location.href='{{ route('login') }}'"><i
                        class="fa-solid fa-left-to-bracket"></i> <i class="fa-solid fa-user"></i> Đăng Nhập</button>
                <button onclick="window.location.href='{{ route('register') }}'"><i class="fa-solid fa-key"></i> Đăng
                    Ký</button>
            @endif
        </div>
    </div>

    <div class="main" style="display: flex; gap: 20px; padding: 20px;">
        <div class="sidebar-left" style="flex: 1; max-width: 300px;">
            <h3>Tin Nổi Bật</h3>
            <ul>
                @foreach ($latestArticles as $article)
                    <li><a href="{{ route('articles.show', $article->id) }}"
                            style="text-decoration: none; color: inherit;">{{ $article->title }}</a></li>
                @endforeach

                @foreach ($popularArticles as $article)
                    <li><a href="{{ route('articles.show', $article->id) }}"
                            style="text-decoration: none; color: inherit;">{{ $article->title }}</a></li>
                @endforeach
                <li>
                    <div onclick="window.location='{{ route('articles.popular') }}'"
                        style="cursor:pointer; color:#78bcc4; text-decoration: underline;">
                        Tin hot nhất
                    </div>
                </li>
            </ul>

            <hr style="margin: 20px 0; border-color: #888; border-width: 2px;" />

            <h3 style="white-space: nowrap;">Tin trong nước</h3>
            <ul>
                @foreach ($localArticles as $article)
                    <li><a href="{{ route('articles.show', $article->id) }}"
                            style="text-decoration: none; color: inherit;">{{ $article->title }}</a></li>
                @endforeach
            </ul>

            <h3 style="white-space: nowrap;">Tin quốc tế</h3>
            <ul>
                @foreach ($internationalArticles as $article)
                    <li><a href="{{ route('articles.show', $article->id) }}"
                            style="text-decoration: none; color: inherit;">{{ $article->title }}</a></li>
                @endforeach
            </ul>

            <hr style="margin: 20px 0; border-color: #888; border-width: 2px;" />


            @if (isset($relatedArticles) && count($relatedArticles) > 0)
                <h3 style="white-space: nowrap;">Tin liên quan</h3>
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
        </div>

        <div class="content" id="main-content" style="flex: 3; max-width: 800px; min-width: 600px;">
            @hasSection('header')
                <h2>@yield('header')</h2>
            @endif

            <div id="content-section">
                @yield('content')
            </div>

        </div>

        <div class="sidebar-right" style="flex: 1; max-width: 200px;">
            <h3>Quảng Cáo</h3>
            <div class="ad-banner" style="margin-bottom: 15px;">
                <a href="https://vinfastauto.com/vn_vi" target="_blank">
                    <img src="https://cdn.petrotimes.vn/stores/news_dataimages/chudiepquynh/092018/06/14/vinfast-chinh-thuc-cong-bo-hinh-anh-mau-xe-se-gioi-thieu-tai-viet-nam-cuoi-nam-nay-42-.9483.gif"
                        alt="Quảng cáo 1" style="width: 100%; border-radius: 8px;">
                </a>
            </div>
            <div class="ad-banner">
                <a href="https://vinfastauto.com/vn_vi" target="_blank">
                    <img src="https://cdn.petrotimes.vn/stores/news_dataimages/chudiepquynh/092018/06/14/vinfast-chinh-thuc-cong-bo-hinh-anh-mau-xe-se-gioi-thieu-tai-viet-nam-cuoi-nam-nay-43-.2734.gif"
                        alt="Quảng cáo 2" style="width: 100%; border-radius: 8px;">
                </a>
            </div>
            <div class="ad-banner">
                <a href="https://en.psg.fr/" target="_blank">
                    <img src="https://media1.tenor.com/m/_2N14gP0xosAAAAC/paris-saint-germain-psg.gif"
                        alt="Quảng cáo 2" style="width: 100%; border-radius: 8px; margin-top:20px;">
                </a>
            </div>
        </div>
    </div>

    <div class="footer"
        style="text-align: center; padding: 15px 0; background: #002c3e; color: white; margin-top: 30px;">
        &copy; 2025 Trang Tin Tức - Văn Thành Vip Pro Design.</div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>



    @yield('scripts')


    @include('chat.index')

</body>

</html>
