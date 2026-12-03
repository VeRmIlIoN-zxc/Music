<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    /** @use HasFactory<\Database\Factories\GenreFactory> */
    use HasFactory;

    protected $fillable = ['title', 'slug'];

    public function tracks()
    {
        return $this->hasMany(Track::class);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
