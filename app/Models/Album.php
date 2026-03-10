<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'singer_id', 'composer_id'];

    // Một album có thể thuộc về một ca sĩ
    public function singer()
    {
        return $this->belongsTo(Singer::class);
    }

    // Một album có thể thuộc về một nhạc sĩ
    public function composer()
    {
        return $this->belongsTo(Composer::class);
    }

    // Một album có nhiều bài hát
    public function songs()
    {
        return $this->hasMany(Song::class);
    }
}
