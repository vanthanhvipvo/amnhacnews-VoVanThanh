<?php

namespace App\Http\Controllers;

use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;

class ImageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index']);
    }

    public function index(Request $request)
    {
        $query = Image::query();

        if ($request->filled('keyword')) {
            $keyword = $request->input('keyword');
            $query->where(function ($q) use ($keyword) {
                $q->where('content', 'like', "%{$keyword}%")
                    ->orWhere('image_path', 'like', "%{$keyword}%");
            });
        }


        // paginate trực tiếp, KHÔNG gọi get() sau paginate()
        $images = $query->orderByDesc('created_at')->paginate(12);

        if ($request->ajax()) {
            return view('images._images_list', compact('images'))->render();
        }

        return view('images.index', compact('images'));
    }



    public function create()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        return view('images.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'content' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,bmp|max:2048',
            'image_url' => 'nullable|url'
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images', 'public');
        } elseif ($request->filled('image_url')) {
            $url = $request->input('image_url');
            try {
                $imageData = Http::timeout(10)->get($url);
            } catch (\Exception $e) {
                return back()->withErrors(['image_url' => 'Lỗi tải ảnh từ URL.']);
            }

            if (!$imageData->successful()) {
                return back()->withErrors(['image_url' => 'Không thể tải ảnh từ URL.']);
            }

            $extension = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION);
            $filename = 'images/' . Str::random(20) . '.' . $extension;
            Storage::disk('public')->put($filename, $imageData->body());
            $imagePath = $filename;
        }

        if (!$imagePath) {
            return back()->withErrors(['image' => 'Chưa chọn ảnh hoặc URL.']);
        }

        Image::create([
            'image_path' => $imagePath,
            'content' => $request->input('content'),
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('images.index')->with('success', 'Thêm ảnh thành công.');
    }

    public function edit(Image $image)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        return view('images.edit', compact('image'));
    }

    public function update(Request $request, Image $image)
    {
        $request->validate([
            'content' => 'nullable|string|max:1000',
        ]);

        $image->update([
            'content' => $request->content,
        ]);

        return redirect()->route('images.index')->with('success', 'Cập nhật ảnh thành công.');
    }

    public function destroy(Image $image)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return redirect()->route('images.index')->with('success', 'Xóa ảnh thành công.');
    }
}
