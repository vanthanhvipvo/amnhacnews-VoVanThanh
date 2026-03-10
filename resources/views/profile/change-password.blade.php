@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 600px; margin: 20px auto;">
    <h2>Đổi mật khẩu</h2>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 10px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div style="color: green; margin-bottom: 10px;">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('change.password.post') }}">
        @csrf
        <div style="margin-bottom: 10px;">
            <label for="current_password">Mật khẩu hiện tại</label><br>
            <input type="password" id="current_password" name="current_password" required style="width: 100%; padding: 8px;">
        </div>

        <div style="margin-bottom: 10px;">
            <label for="new_password">Mật khẩu mới</label><br>
            <input type="password" id="new_password" name="new_password" required style="width: 100%; padding: 8px;">
        </div>

        <div style="margin-bottom: 10px;">
            <label for="new_password_confirmation">Xác nhận mật khẩu mới</label><br>
            <input type="password" id="new_password_confirmation" name="new_password_confirmation" required style="width: 100%; padding: 8px;">
        </div>

        <button type="submit" style="padding: 10px 20px;">Đổi mật khẩu</button>
    </form>
</div>
@endsection
