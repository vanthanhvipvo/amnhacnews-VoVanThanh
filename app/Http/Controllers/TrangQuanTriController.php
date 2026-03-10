<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Article;
use App\Models\Composer;
use App\Models\Image;
use App\Models\Video;
use App\Models\Song;
use App\Models\Luudien;
use App\Models\Singer;
use Illuminate\Http\Request;

class TrangQuanTriController extends Controller
{
    public function index()
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        if (!$user || !in_array($user->role, ['user', 'admin'])) {
            return redirect()->route('login');
        }

        // Load existing user images from storage/anhcosan
        $storagePath = storage_path('app/public/anhcosan');
        $existingImages = [];
        if (is_dir($storagePath)) {
            $files = scandir($storagePath);
            foreach ($files as $file) {
                if (in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'])) {
                    $existingImages[] = 'storage/anhcosan/' . $file;
                }
            }
        }

        // Nếu không phải admin, chỉ trả về hồ sơ cá nhân và truyền các biến rỗng để tránh lỗi
        if ($user->role !== 'admin') {
            $users = collect();
            $articles = collect();
            $images = collect();
            $videos = collect();
            $songs = collect();
            $luudiens = collect();

            return view('trangquantri.index', compact(
                'user',
                'users',
                'articles',
                'images',
                'videos',
                'songs',
                'luudiens',
                'existingImages'
            ));
        }

        $users = User::all();
        $articles = Article::all();
        $images = Image::all();
        $videos = Video::all();

        // Load song kèm album và singer/composer
        $songs = Song::with(['album.singer', 'album.composer'])->get();

        $luudiens = Luudien::all();

        return view('trangquantri.index', compact(
            'user',
            'users',
            'articles',
            'images',
            'videos',
            'songs',
            'luudiens',
            'existingImages'
        ));
    }
}
