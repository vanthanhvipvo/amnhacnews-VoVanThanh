<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function updatePassword(Request $request, User $user)
    {
        $request->validate([
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->route('trangquantri.index')->with('success', 'Đổi mật khẩu thành công cho tài khoản.');
    }

    public function destroy(User $user)
    {
        // Không xóa session người dùng khi xóa tài khoản

        $user->delete();

        return redirect()->route('trangquantri.index')->with('success', 'Xóa tài khoản thành công.');
    }

    public function update(Request $request, $user)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,bmp|max:2048',
            'selected_image' => 'nullable|string',
        ]);

        $user = User::findOrFail($user); // đảm bảo luôn tìm thấy

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('anhdaidien', 'public');
            $user->image = $imagePath;
        } elseif ($request->filled('selected_image')) {
            $selectedImage = $request->input('selected_image');
            // Remove 'storage/' prefix if present
            if (strpos($selectedImage, 'storage/anhcosan/') === 0) {
                $selectedImage = substr($selectedImage, strlen('storage/'));
            }
            $user->image = $selectedImage;
        }

        $user->save();

        return redirect()->route('trangquantri.index')->with('success', 'Cập nhật tài khoản thành công.');
    }
}
