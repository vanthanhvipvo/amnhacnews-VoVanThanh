<?php

namespace App\Http\Controllers;

use App\Models\Luudien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class LuudienController extends Controller
{
    public function __construct()
    {
        // Middleware xác thực, trừ các route xem danh sách và chi tiết
        $this->middleware('auth')->except(['index', 'show']);
    }

    public function index(Request $request)
    {
        $query = Luudien::query();

        if ($request->filled('keyword')) {
            $keyword = $request->input('keyword');
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        $luudiens = $query->orderByDesc('created_at')->paginate(10);

        return view('luudien.index', compact('luudiens'));
    }

    public function create()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Bạn không có quyền truy cập trang này.');
        }

        return view('luudien.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'image_url' => 'nullable|url',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('luudiens', 'public');
        } elseif ($request->filled('image_url')) {
            $imageUrl = $request->input('image_url');
            try {
                $imageContents = Http::get($imageUrl)->body();
                $imageName = 'luudiens/' . uniqid() . '.' . pathinfo(parse_url($imageUrl, PHP_URL_PATH), PATHINFO_EXTENSION);
                Storage::disk('public')->put($imageName, $imageContents);
                $imagePath = $imageName;
            } catch (\Exception $e) {
                // Nếu tải ảnh không thành công, bỏ qua và không lưu ảnh
                $imagePath = null;
            }
        }

        Luudien::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imagePath,
            'image_url' => null,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('luudien.index')->with('success', 'Lưu điện đã được tạo thành công.');
    }

    public function edit(Luudien $luudien)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Bạn không có quyền truy cập trang này.');
        }

        return view('luudien.edit', compact('luudien'));
    }

    public function update(Request $request, Luudien $luudien)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Bạn không có quyền thực hiện hành động này.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
            'image_url' => 'nullable|url',
        ]);

        $imagePath = $luudien->image;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('luudiens', 'public');
        } elseif ($request->filled('image_url')) {
            $imageUrl = $request->input('image_url');
            try {
                $imageContents = Http::get($imageUrl)->body();
                $imageName = 'luudiens/' . uniqid() . '.' . pathinfo(parse_url($imageUrl, PHP_URL_PATH), PATHINFO_EXTENSION);
                Storage::disk('public')->put($imageName, $imageContents);
                $imagePath = $imageName;
            } catch (\Exception $e) {
                $imagePath = $luudien->image;
            }
        }

        $luudien->update([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imagePath,
            'image_url' => null,
        ]);

        return redirect()->route('luudien.index')->with('success', 'Lưu điện đã được cập nhật thành công.');
    }

    public function show(Luudien $luudien)
    {
        $luudien->increment('views');

        // Lấy 3 tin luudiens gần nhất, trừ tin hiện tại
        $relatedArticlesFromLuudiens = Luudien::where('id', '!=', $luudien->id)
            ->orderByDesc('created_at')
            ->take(3)
            ->get();

        // Lấy 3 tin articles gần nhất
        $relatedArticlesFromArticles = \App\Models\Article::orderByDesc('created_at')
            ->take(3)
            ->get();

        // Gộp 2 bộ tin và sắp xếp theo created_at giảm dần, lấy 3 tin đầu
        $relatedArticles = $relatedArticlesFromLuudiens->merge($relatedArticlesFromArticles)
            ->sortByDesc('created_at')
            ->take(3)
            ->values()
            ->map(function ($item) {
                return (object)[
                    'title' => $item->title,
                    'url' => $item instanceof Luudien ? route('luudien.show', $item->id) : route('articles.show', $item->id),
                ];
            });

        return view('luudien.show', compact('luudien', 'relatedArticles'));
    }

    public function destroy(Luudien $luudien)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Bạn không có quyền thực hiện hành động này.');
        }

        $luudien->delete();

        return redirect()->route('luudien.index')->with('success', 'Lưu điện đã được xóa thành công.');
    }
}
