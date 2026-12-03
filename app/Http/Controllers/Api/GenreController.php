<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGenreRequest;
use App\Http\Requests\UpdateGenreRequest;
use App\Http\Resources\GenreResource;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GenreController extends Controller
{
        public function index(Request $request)
    {
        $genres = Genre::query()
            ->withCount('tracks')
            ->when($request->get('search'), fn ($q, $term) =>
                $q->where('title', 'like', "%{$term}%"))
            ->paginate(10);

        return GenreResource::collection($genres);
    }

    public function show(Genre $genre)
    {
        return new GenreResource($genre->loadCount('tracks'));
    }

    public function store(StoreGenreRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['title']);
        $genre = Genre::create($data);
        return (new GenreResource($genre->loadCount('tracks')))->response()->setStatusCode(201);
    }

    public function update(UpdateGenreRequest $request, Genre $genre)
    {
        $genre->update($request->validated());
        return new GenreResource($genre->loadCount('tracks'));
    }

    public function destroy(Genre $genre)
    {
        if ($genre->tracks()->exists()) {
            return response()->json([
                'message' => 'Нельзя удалить жанр со связанными треками',
                'code'    => 'HAS_TRACKS',
            ], 422);
        }
        $genre->delete();
        return response()->json(['message' => 'Удалено']);
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;
        while (Genre::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }
        return $slug;
    }
}
