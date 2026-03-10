<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VideoController extends Controller
{
    public function __construct()
    {
        // Middleware xác thực, trừ các route xem danh sách và chi tiết video
        $this->middleware('auth')->except(['index', 'show']);
    }

    public function index(Request $request)
    {
        $query = Video::query();

        if ($request->filled('keyword')) {
            $keyword = $request->input('keyword');
            // Tìm kiếm theo title video, bạn có thể thêm search các trường khác nếu muốn
            $query->where('title', 'like', "%{$keyword}%");
        }

        $videos = $query->orderByDesc('created_at')->paginate(10);

        return view('videos.index', compact('videos'));
    }

    public function create()
    {
        // Chỉ admin mới được tạo video
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Bạn không có quyền truy cập trang này.');
        }

        return view('videos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            // 'url' => 'required|url',  // bỏ validate url nếu dùng upload file
        ]);

        $videoPath = null;
        $videoUrl = null;

        if ($request->hasFile('video')) {
            $file = $request->file('video');
            $videoPath = $file->store('videos', 'public');  // lưu vào storage/app/public/videos
        } else if ($request->filled('video_url')) {
            $videoUrl = $request->video_url;
        } else {
            return back()->withErrors(['video' => 'Bạn phải chọn file hoặc nhập URL video.']);
        }

        Video::create([
            'title' => $request->title,
            'video_path' => $videoPath,
            'video_url' => $videoUrl,
            'description' => $request->description,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('videos.index')->with('success', 'Tạo video thành công.');
    }




    public function edit(Video $video)
    {
        // Chỉ admin mới được chỉnh sửa
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Bạn không có quyền truy cập trang này.');
        }

        return view('videos.edit', compact('video'));
    }

    public function update(Request $request, Video $video)
    {
        // Chỉ admin mới được cập nhật
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Bạn không có quyền thực hiện hành động này.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            // 'url' => 'required|url',  // bỏ validate url nếu dùng upload file
        ]);

        $videoPath = $video->video_path;
        $videoUrl = $video->video_url;

        if ($request->hasFile('video')) {
            $file = $request->file('video');
            $videoPath = $file->store('videos', 'public');
            $videoUrl = null; // clear video_url if uploading new file
        } else if ($request->filled('video_url')) {
            $videoUrl = $request->video_url;
            $videoPath = null; // clear video_path if using URL
        }

        $video->update([
            'title' => $validated['title'],
            'video_path' => $videoPath,
            'video_url' => $videoUrl,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('videos.index')->with('success', 'Cập nhật video thành công.');
    }

    public function destroy(Video $video)
    {
        // Chỉ admin mới được xóa
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Bạn không có quyền thực hiện hành động này.');
        }

        $video->delete();

        return redirect()->route('videos.index')->with('success', 'Xóa video thành công.');
    }
}
