<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    public function __construct()
    {
        // Chỉ bắt auth cho gửi bình luận
        $this->middleware('auth')->only(['storeComment']);
    }

    public function index(Request $request)
    {
        $query = Article::query();

        // Nếu có từ khóa tìm kiếm, lọc theo tiêu đề hoặc mô tả
        if ($request->filled('keyword')) {
            $keyword = $request->input('keyword');
            $query->where('title', 'like', "%{$keyword}%");
        }

        // Lấy danh sách chính có hoặc không áp dụng tìm kiếm
        $articles = $query->orderByDesc('created_at')->paginate(10);

        // Nếu là yêu cầu AJAX, trả về partial view chỉ danh sách bài viết
        if ($request->ajax()) {
            return view('articles._articles_list', compact('articles'))->render();
        }

        // Nếu đang tìm kiếm, không cần lấy các phần bài viết phụ
        if ($request->filled('keyword')) {
            return view('articles.index', compact('articles'));
        }

        // Nếu không tìm kiếm, lấy thêm các danh sách phụ
        $latestArticles = Article::orderByDesc('created_at')->take(3)->get();

        $popularArticles = Article::whereNotIn('id', $latestArticles->pluck('id'))
            ->orderByDesc('views')
            ->take(3)
            ->get();

        $localArticles = Article::where('news_type', 'trong-nuoc')
            ->orderByDesc('created_at')
            ->take(3)
            ->get();

        $internationalArticles = Article::where('news_type', 'quoc-te')
            ->orderByDesc('created_at')
            ->take(3)
            ->get();

        return view('articles.index', compact(
            'articles',
            'latestArticles',
            'popularArticles',
            'localArticles',
            'internationalArticles'
        ));
    }


    public function popular()
    {
        $articles = Article::orderByDesc('views')->paginate(10);
        $latestArticles = Article::orderByDesc('created_at')->take(3)->get();
        $popularArticles = Article::whereNotIn('id', $latestArticles->pluck('id'))
            ->orderByDesc('views')
            ->take(3)
            ->get();

        return view('articles.index', compact('articles', 'latestArticles', 'popularArticles'));
    }

    public function localNews()
    {
        $articles = Article::where('news_type', 'trong-nuoc')->orderByDesc('created_at')->paginate(10);
        $latestArticles = Article::orderByDesc('created_at')->take(3)->get();
        $popularArticles = Article::whereNotIn('id', $latestArticles->pluck('id'))
            ->orderByDesc('views')
            ->take(3)
            ->get();

        return view('articles.index', compact('articles', 'latestArticles', 'popularArticles'));
    }

    public function internationalNews()
    {
        $articles = Article::where('news_type', 'quoc-te')->orderByDesc('created_at')->paginate(10);
        $latestArticles = Article::orderByDesc('created_at')->take(3)->get();
        $popularArticles = Article::whereNotIn('id', $latestArticles->pluck('id'))
            ->orderByDesc('views')
            ->take(3)
            ->get();

        return view('articles.index', compact('articles', 'latestArticles', 'popularArticles'));
    }


    public function show(Article $article)
    {
        $article->increment('views');
        $comments = $article->comments()->with('user')->latest()->get();

        // Lấy 3 tin articles gần nhất, trừ bài hiện tại
        $relatedArticlesFromArticles = Article::where('id', '!=', $article->id)
            ->orderByDesc('created_at')
            ->take(3)
            ->get()
            ->map(function ($item) {
                return [
                    'title' => $item->title,
                    'url' => route('articles.show', $item->id),
                    'created_at' => $item->created_at,
                ];
            });

        // Lấy 3 tin luudiens gần nhất
        $relatedArticlesFromLuudiens = \App\Models\Luudien::orderByDesc('created_at')
            ->take(3)
            ->get()
            ->map(function ($item) {
                return [
                    'title' => $item->title,
                    'url' => route('luudien.show', $item->id),
                    'created_at' => $item->created_at,
                ];
            });

        // Gộp 2 bộ tin và sắp xếp theo created_at giảm dần, lấy 3 tin đầu
        $relatedArticles = $relatedArticlesFromArticles->merge($relatedArticlesFromLuudiens)
            ->sortByDesc('created_at')
            ->take(3)
            ->values()
            ->map(function ($item) {
                return (object)[
                    'title' => $item['title'],
                    'url' => $item['url'],
                ];
            });

        return view('articles.show', compact('article', 'comments', 'relatedArticles'));
    }

    public function create()
    {
        // Chỉ admin qua middleware ở route mới được vào đây
        return view('articles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'image_url' => 'nullable|url',
            'news_type' => 'required|string|in:trong-nuoc,quoc-te',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('articles', 'public');
        } elseif ($request->filled('image_url')) {
            $imagePath = $request->input('image_url');
        }

        Article::create([
            'title' => $request->title,
            'content' => $request->content,
            'user_id' => Auth::id(),
            'views' => 0,
            'image' => $imagePath,
            'news_type' => $request->news_type,
        ]);

        return redirect()->route('articles.index')->with('success', 'Tạo bài viết thành công.');
    }

    public function edit(Article $article)
    {
        return view('articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'image_url' => 'nullable|url',
            'category' => 'required|string',
            'news_type' => 'required|string|in:trong-nuoc,quoc-te',
        ]);

        $imagePath = $article->image;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('articles', 'public');
        } elseif ($request->filled('image_url')) {
            $imagePath = $request->input('image_url');
        }

        $article->update([
            'title' => $request->title,
            'content' => $request->content,
            'image' => $imagePath,
            'category' => $request->category,
            'news_type' => $request->news_type,
        ]);

        return redirect()->route('articles.index')->with('success', 'Cập nhật bài viết thành công.');
    }

    public function destroy(Article $article)
    {
        $article->delete();
        return redirect()->route('articles.index')->with('success', 'Xóa bài viết thành công.');
    }

    public function storeComment(Request $request, Article $article)
    {
        $user = $request->user();

        if (!in_array($user->role, ['user', 'admin'])) {
            abort(403, 'Bạn không có quyền gửi bình luận.');
        }

        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $comment = $article->comments()->create([
            'user_id' => $user->id,
            'content' => $request->content,
        ]);

        if ($request->ajax()) {
            $comment->load('user');
            return response()->json([
                'success' => true,
                'comment' => [
                    'user_name' => $comment->user->name,
                    'content' => $comment->content,
                    'created_at' => $comment->created_at->diffForHumans(),
                ],
            ]);
        }

        return redirect()->route('articles.show', $article)->with('success', 'Bình luận đã được gửi.');
    }
}
