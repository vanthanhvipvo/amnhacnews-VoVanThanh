<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Article;
use App\Models\Image;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            // Lấy 5 bài mới nhất
            $latestArticles = Article::latest()->take(5)->get();

            // Lấy ID của các bài mới nhất để loại trừ khỏi danh sách phổ biến
            $latestIds = $latestArticles->pluck('id');

            // Lấy 5 bài phổ biến, loại bỏ các bài đã có trong danh sách mới nhất
            $popularArticles = Article::whereNotIn('id', $latestIds)
                ->orderBy('views', 'desc')
                ->take(5)
                ->get();

            // Lấy 5 bài trong nước mới nhất
            $localArticles = Article::where('news_type', 'trong-nuoc')->orderByDesc('created_at')->take(5)->get();

            // Lấy 5 bài quốc tế mới nhất
            $internationalArticles = Article::where('news_type', 'quoc-te')->orderByDesc('created_at')->take(5)->get();

            // Lấy tất cả ảnh mới nhất
            $images = Image::latest()->get();

            // Gửi biến ra view
            $view->with('latestArticles', $latestArticles)
                ->with('popularArticles', $popularArticles)
                ->with('localArticles', $localArticles)
                ->with('internationalArticles', $internationalArticles)
                ->with('images', $images);
        });
    }
}
