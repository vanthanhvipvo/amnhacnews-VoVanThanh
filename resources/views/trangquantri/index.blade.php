@extends('layouts.app')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/taikhoan.css') }}">
    <style>
        .container {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            display: flex;
            gap: 20px;
            padding: 20px;
        }

        .sidebar {
            width: 220px;
            background-color: #e9b2b2;
            border-right: 2px solid #000;
            padding: 20px 10px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .sidebar button {
            background: none;
            border: none;
            padding: 10px;
            text-align: left;
            cursor: pointer;
            font-weight: 600;
            border-radius: 4px;
            transition: background-color 0.3s ease;
        }

        .sidebar button.active,
        .sidebar button:hover {
            background-color: #007bff;
            color: white;
        }

        .content {
            flex: 1;
            padding: 10px 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f0f0f0;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background-color: #fefefe;
            margin: 10% auto;
            padding: 20px;
            border-radius: 8px;
            width: 320px;
            position: relative;
        }

        .modal-close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .search-input {
            width: 100%;
            padding: 8px 12px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
    </style>
@endsection

@section('content')
    <div class="container">
        <div class="main-content">
            <div class="sidebar">
                <button class="active" onclick="showSection('profile')">Hồ sơ</button>
                @if (Auth::user()->role === 'admin')
                    <button onclick="showSection('account')">Quản lý tài khoản</button>
                    <button onclick="showSection('articles')">Quản lý tin</button>
                    <button onclick="showSection('images')">Quản lý ảnh</button>
                    <button onclick="showSection('videos')">Quản lý video</button>
                    <button onclick="showSection('music')">Quản lý âm nhạc</button>
                    <button onclick="showSection('luudien')">Quản lý lưu diễn</button>
                @endif

            </div>

            <div class="content">
                <!-- Hồ sơ -->
                <div id="profile" class="section active">
                    <h2>Hồ sơ cá nhân</h2>
                    @php
                        $user = Auth::user();
                        $userImage = $user->image ? asset('storage/' . $user->image) : asset('img/default-user.png');
                    @endphp
                    <div style="margin-bottom: 15px;">
                        <img src="{{ $userImage }}" alt="Ảnh đại diện"
                            style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 2px solid #007bff;">
                    </div>
                    <p><strong>Họ tên:</strong> {{ $user->name }}</p>
                    <p><strong>Email:</strong> {{ $user->email }}</p>
                    <button onclick="openImageUploadModal()"
                        style="margin-bottom: 15px; padding: 8px 12px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">Thêm
                        / Cập nhật ảnh</button>
                    <a href="{{ route('trangquantri.change_password_form') }}"
                        style="display: inline-block; padding: 8px 12px; background-color: #007bff; color: white; border-radius: 4px; text-decoration: none;">Đổi
                        mật khẩu</a>
                </div>

                @include('trangquantri._image_upload_modal')

                <!-- Quản lý tài khoản -->
                <div id="account" class="section" style="display:none;">
                    <h2>Quản lý tài khoản</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tên</th>
                                <th>Email</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        <button
                                            onclick="openEditModal({{ $user->id }}, '{{ $user->name }}', '{{ $user->email }}')">Sửa</button>
                                        <form action="{{ route('account.destroy', $user->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                onclick="return confirm('Bạn có chắc muốn xóa người dùng này không?')">Xóa</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Quản lý tin -->
                <div id="articles" class="section" style="display:none;">
                    <h2>Quản lý tin</h2>
                    <input type="text" id="searchArticles" class="search-input"
                        placeholder="Tìm kiếm theo tiêu đề hoặc mô tả...">
                    <table id="articlesTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tiêu đề</th>
                                <th>Ngày</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($articles as $article)
                                <tr>
                                    <td>{{ $article->id }}</td>
                                    <td>{{ $article->title }}</td>
                                    <td>{{ $article->created_at->format('Y-m-d') }}</td>
                                    <td>
                                        <a href="{{ route('admin.articles.edit', $article->id) }}"
                                            style="padding: 4px 8px; background-color: #007bff; color: white; border-radius: 4px; text-decoration: none;">Sửa</a>
                                        <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Bạn có chắc chắn muốn xóa?')">Xóa</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Quản lý ảnh -->
                <div id="images" class="section" style="display:none;">
                    <h2>Quản lý ảnh</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tên ảnh</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($images as $image)
                                <tr>
                                    <td>{{ $image->id }}</td>
                                    <td>{{ $image->content }}</td>
                                    <td>
                                        <a href="{{ route('admin.images.edit', $image->id) }}"
                                            style="padding: 4px 8px; background-color: #007bff; color: white; border-radius: 4px; text-decoration: none;">Sửa</a>
                                        <form action="{{ route('admin.images.destroy', $image) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Bạn có chắc chắn muốn xóa?')">Xóa</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Quản lý video -->
                <div id="videos" class="section" style="display:none;">
                    <h2>Quản lý video</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tiêu đề</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($videos as $video)
                                <tr>
                                    <td>{{ $video->id }}</td>
                                    <td>{{ $video->title }}</td>
                                    <td>
                                        <a href="{{ route('admin.videos.edit', $video->id) }}"
                                            style="padding: 4px 8px; background-color: #007bff; color: white; border-radius: 4px; text-decoration: none;">Sửa</a>
                                        <form action="{{ route('admin.videos.destroy', $video) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Bạn có chắc chắn muốn xóa?')">Xóa</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Quản lý âm nhạc -->
                <div id="music" class="section" style="display:none;">
                    <h2>Quản lý âm nhạc</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Bài hát</th>
                                <th>Ca sĩ</th>
                                <th>Album</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($songs as $song)
                                <tr>
                                    <td>{{ $song->id }}</td>
                                    <td>{{ $song->title }}</td>
                                    <td>
                                        @if ($song->album->singer)
                                            {{ $song->album->singer->name }}
                                        @elseif ($song->album->composer)
                                            {{ $song->album->composer->name }}
                                        @else
                                            Không có ca sĩ/nhạc sĩ
                                        @endif
                                    </td>
                                    <td>{{ $song->album->title ?? 'Không có album' }}</td>
                                    <td>
                                        <a href="{{ route('admin.music.edit', $song->id) }}"
                                            style="padding: 4px 8px; background-color: #007bff; color: white; border-radius: 4px; text-decoration: none;">Sửa</a>
                                        <form action="{{ route('admin.music.destroy', $song) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Bạn có chắc chắn muốn xóa?')">Xóa</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Quản lý lưu diễn -->
                <div id="luudien" class="section" style="display:none;">
                    <h2>Quản lý lưu diễn</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tiêu đề</th>
                                <th>Ảnh</th>
                                <th>Lượt xem</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($luudiens as $luudien)
                                <tr>
                                    <td>{{ $luudien->id }}</td>
                                    <td>{{ $luudien->title }}</td>
                                    <td><img src="{{ asset('storage/' . $luudien->image) }}" alt="Ảnh"
                                            style="max-width:100px; height:auto;"></td>
                                    <td>{{ $luudien->views }}</td>
                                    <td>
                                        <a href="{{ route('admin.luudien.edit', $luudien->id) }}"
                                            style="padding: 4px 8px; background-color: #007bff; color: white; border-radius: 4px; text-decoration: none;">Sửa</a>
                                        <form action="{{ route('admin.luudien.destroy', $luudien) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Bạn có chắc chắn muốn xóa?')">Xóa</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>


            </div>
        </div>



    </div>
@endsection

@section('scripts')
    <script>
        function showSection(id) {
            document.querySelectorAll('.section').forEach(el => el.style.display = 'none');
            document.getElementById(id).style.display = 'block';
            document.querySelectorAll('.sidebar button').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
        }

        document.getElementById('openChangePasswordModal').addEventListener('click', () => {
            document.getElementById('changePasswordModal').style.display = 'block';
        });

        document.getElementById('closeChangePasswordModal').addEventListener('click', () => {
            document.getElementById('changePasswordModal').style.display = 'none';
        });

        window.addEventListener('click', function(event) {
            const modal = document.getElementById('changePasswordModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        });

        // Search articles in table
        document.getElementById('searchArticles').addEventListener('input', function() {
            const filter = this.value.toLowerCase();
            const rows = document.querySelectorAll('#articlesTable tbody tr');
            rows.forEach(row => {
                const title = row.cells[1].textContent.toLowerCase();
                const match = title.includes(filter);
                row.style.display = match ? '' : 'none';
            });
        });

        // Placeholder functions for edit/delete buttons
        function editArticle(id) {
            alert('Chức năng sửa bài viết ID ' + id + ' chưa được triển khai.');
        }

        function deleteArticle(id) {
            if (confirm('Bạn có chắc muốn xóa bài viết ID ' + id + '?')) {
                alert('Chức năng xóa bài viết ID ' + id + ' chưa được triển khai.');
            }
        }

        function editImage(id) {
            alert('Chức năng sửa ảnh ID ' + id + ' chưa được triển khai.');
        }

        function deleteImage(id) {
            if (confirm('Bạn có chắc muốn xóa ảnh ID ' + id + '?')) {
                alert('Chức năng xóa ảnh ID ' + id + ' chưa được triển khai.');
            }
        }

        function editVideo(id) {
            alert('Chức năng sửa video ID ' + id + ' chưa được triển khai.');
        }

        function deleteVideo(id) {
            if (confirm('Bạn có chắc muốn xóa video ID ' + id + '?')) {
                alert('Chức năng xóa video ID ' + id + ' chưa được triển khai.');
            }
        }

        function editSong(id) {
            alert('Chức năng sửa bài hát ID ' + id + ' chưa được triển khai.');
        }

        function deleteSong(id) {
            if (confirm('Bạn có chắc muốn xóa bài hát ID ' + id + '?')) {
                alert('Chức năng xóa bài hát ID ' + id + ' chưa được triển khai.');
            }
        }

        function editLuudien(id) {
            alert('Chức năng sửa lưu diễn ID ' + id + ' chưa được triển khai.');
        }

        function deleteLuudien(id) {
            if (confirm('Bạn có chắc muốn xóa lưu diễn ID ' + id + '?')) {
                fetch(`/luudien/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(response => {
                        if (response.ok) {
                            alert('Xóa lưu diễn thành công.');
                            location.reload();
                        } else {
                            alert('Xóa lưu diễn thất bại.');
                        }
                    })
                    .catch(error => {
                        alert('Đã xảy ra lỗi khi xóa lưu diễn.');
                    });
            }
        }
    </script>

    <script>
        function openEditModal(id, name, email) {
            // Tạo modal sửa người dùng
            let modalHtml = `
                <div id="editUserModal" class="modal" style="display:block;">
                    <div class="modal-content">
                        <span class="modal-close" onclick="closeEditModal()">&times;</span>
                        <h3>Sửa người dùng</h3>
            <form method="POST" action="/account/${id}/update" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div>
                    <label for="edit_name">Tên:</label>
                    <input type="text" id="edit_name" name="name" value="${name}" required style="width: 100%; padding: 5px;">
                </div>
                <div>
                    <label for="edit_email">Email:</label>
                    <input type="email" id="edit_email" name="email" value="${email}" required style="width: 100%; padding: 5px;">
                </div>
                <div>
                    <label for="edit_password">Mật khẩu mới:</label>
                    <input type="password" id="edit_password" name="password" placeholder="Để trống nếu không đổi" style="width: 100%; padding: 5px;">
                </div>
                <div>
                    <label for="edit_image">Ảnh đại diện:</label>
                    <input type="file" id="edit_image" name="image" accept="image/*" style="width: 100%; padding: 5px;">
                </div>
                <button type="submit" style="margin-top: 10px; background-color: #007bff; color: white; border: none; padding: 8px 16px; border-radius: 5px; cursor: pointer;">Lưu</button>
            </form>
                    </div>
                </div>
            `;
            document.body.insertAdjacentHTML('beforeend', modalHtml);
        }

        function closeEditModal() {
            const modal = document.getElementById('editUserModal');
            if (modal) {
                modal.remove();
            }
        }
    </script>


@endsection
