@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 400px; margin: 50px auto;">
    <h2>Đổi mật khẩu</h2>
    <form method="POST" action="{{ route('change.password.post') }}">
        @csrf
        <div style="margin-bottom: 15px;">
            <label for="current_password">Mật khẩu hiện tại:</label>
            <input type="password" id="current_password" name="current_password" required style="width: 100%; padding: 8px;">
        </div>
        <div style="margin-bottom: 15px;">
            <label for="new_password">Mật khẩu mới:</label>
            <input type="password" id="new_password" name="new_password" required style="width: 100%; padding: 8px;">
        </div>
        <div style="margin-bottom: 15px;">
            <label for="new_password_confirmation">Xác nhận mật khẩu mới:</label>
            <input type="password" id="new_password_confirmation" name="new_password_confirmation" required style="width: 100%; padding: 8px;">
        </div>
        <button type="submit" style="background-color: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">Cập nhật</button>
    </form>
</div>
@endsection
