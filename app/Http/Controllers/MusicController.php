<?php

namespace App\Http\Controllers;

use App\Models\Singer;
use App\Models\Composer;
use App\Models\Album;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MusicController extends Controller
{
    public function index()
    {
        $singers = Singer::with('albums.songs')->get();
        $composers = Composer::with('albums.songs')->get();

        return view('music.index', compact('singers', 'composers'));
    }

    public function create()
    {
        $singers = Singer::all();
        $composers = Composer::all();

        return view('music.create', compact('singers', 'composers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required|in:singer,composer',
            'name' => 'required|string|max:255',
            'album_existing' => 'nullable|exists:albums,id',
            'album_new' => 'nullable|string|max:255',
            'mp3_file' => 'nullable|file|mimes:mp3',
            //'mp3_url' => 'nullable|url',
            'singer_id' => 'nullable|exists:singers,id',
            'composer_id' => 'nullable|exists:composers,id',
            'singer_new' => 'nullable|string|max:255',
            'composer_new' => 'nullable|string|max:255',
        ]);

        // Create new singer if provided
        if ($request->filled('singer_new')) {
            $singerData = ['name' => $request->singer_new];

            if ($request->hasFile('singer_image')) {
                $singerData['image'] = $request->file('singer_image')->store('singers', 'public');
            } elseif ($request->filled('singer_image_url')) {
                $singerData['image'] = $request->input('singer_image_url');
            }

            $singer = Singer::firstOrCreate(['name' => $request->singer_new], $singerData);
            $singer->save();
            $request->merge(['singer_id' => $singer->id]);
        }

        // Create new composer if provided
        if ($request->filled('composer_new')) {
            $composerData = ['name' => $request->composer_new];

            if ($request->hasFile('composer_image')) {
                $composerData['image'] = $request->file('composer_image')->store('composers', 'public');
            } elseif ($request->filled('composer_image_url')) {
                $composerData['image'] = $request->input('composer_image_url');
            }

            $composer = Composer::firstOrCreate(['name' => $request->composer_new], $composerData);
            $composer->save();
            $request->merge(['composer_id' => $composer->id]);
        }

        // Determine album
        if ($request->filled('album_new')) {
            if ($request->category == 'singer') {
                $existingAlbum = Album::where('title', $request->album_new)
                    ->where('singer_id', $request->singer_id)
                    ->first();
                if ($existingAlbum) {
                    $album = $existingAlbum;
                } else {
                    $album = Album::create([
                        'title' => $request->album_new,
                        'singer_id' => $request->singer_id,
                        'composer_id' => null,
                    ]);
                }
            } else {
                $existingAlbum = Album::where('title', $request->album_new)
                    ->where('composer_id', $request->composer_id)
                    ->first();
                if ($existingAlbum) {
                    $album = $existingAlbum;
                } else {
                    $album = Album::create([
                        'title' => $request->album_new,
                        'composer_id' => $request->composer_id,
                        'singer_id' => null,
                    ]);
                }
            }
        } elseif ($request->filled('album_existing')) {
            $album = Album::find($request->album_existing);
        } else {
            return back()->withErrors(['album_existing' => 'Vui lòng chọn hoặc tạo album mới'])->withInput();
        }

        // Handle mp3 file
        $mp3Path = null;
        if ($request->hasFile('mp3_file')) {
            $mp3Path = $request->file('mp3_file')->store('music', 'public');
        } else {
            return back()->withErrors(['mp3_file' => 'Vui lòng tải lên file mp3'])->withInput();
        }

        // Create song
        $song = Song::create([
            'title' => $request->name,
            'album_id' => $album->id,
            'mp3_path' => $mp3Path,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('music.index')->with('success', 'Bài hát đã được thêm thành công.');
    }

    public function destroy(Song $music)
    {
        if ($music->mp3_path) {
            Storage::disk('public')->delete($music->mp3_path);
        }
        $music->delete();

        return redirect()->route('music.index')->with('success', 'Bài hát đã được xóa thành công.');
    }
}
