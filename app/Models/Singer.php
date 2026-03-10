<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Album;

class Singer extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'image'];

    public function albums()
    {
        return $this->hasMany(Album::class);
    }
}
