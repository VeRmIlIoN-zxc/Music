<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Track extends Model
{
    /** @use HasFactory<\Database\Factories\TrackFactory> */
    use HasFactory;

    protected $fillable = ['listener_id', 'genre_id', 'title', 'description','duration', 'status', 'published_at',];

    protected $casts = ['published_at' => 'datetime'];

    public function listener()
    {
        return $this->belongsTo(Listener::class);
    }

    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }

    public function getDurationFormattedAttribute()
    {
        $m = intdiv($this->duration, 60);
        $s = $this->duration % 60;
        return sprintf('%02d:%02d', $m, $s);
    }

    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at');
    }

    public function scopeSearch($query, ?string $term)
    {
        return $query->when($term, function ($q) use ($term) {
            $q->where(function ($qq) use ($term) {
                $qq->where('title', 'like', "%{$term}%")
                   ->orWhere('description', 'like', "%{$term}%");
            });
        });
    }

    public function scopeSortByDuration($query, ?string $direction)
    {
        return $query->when($direction, fn ($q) =>
            $q->orderBy('duration', $direction === 'desc' ? 'desc' : 'asc')
        );
    }
}
