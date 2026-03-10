<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Composer extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'image'];

    public function albums()
    {
        return $this->hasMany('App\Models\Album');
    }
}
