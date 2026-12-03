<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTrackRequest;
use App\Http\Requests\UpdateTrackRequest;
use App\Http\Resources\TrackResource;
use App\Models\Track;
use Illuminate\Http\Request;

class TrackController extends Controller
{
    public function index(Request $request)
    {
        $tracks = Track::query()
            ->with(['listener:id,name', 'genre:id,title,slug'])
            ->when(!$request->user(), fn ($q) => $q->published())
            ->search($request->get('search'))
            ->sortByDuration($request->get('sort'))
            ->when($request->get('genre'), fn ($q, $slug) =>
                $q->whereHas('genre', fn ($g) => $g->where('slug', $slug)))
            ->paginate(10);

        return TrackResource::collection($tracks);
    }

    public function show(Track $track)
    {
        $track->load(['listener:id,name', 'genre:id,title,slug']);
        return new TrackResource($track);
    }

    public function store(StoreTrackRequest $request)
    {
        $data = $request->validated();
        $data['listener_id'] = $request->user()->id;

        if (($data['status'] ?? null) === 'published') {
            $data['published_at'] = now();
        }

        $track = Track::create($data);
        $track->load(['listener:id,name', 'genre:id,title,slug']);

        return (new TrackResource($track))->response()->setStatusCode(201);
    }

    public function update(UpdateTrackRequest $request, Track $track)
    {
        abort_if($track->listener_id !== $request->user()->id, 403, 'Доступ запрещён');

        $data = $request->validated();
        if (($data['status'] ?? null) === 'published' && !$track->published_at) {
            $data['published_at'] = now();
        }

        $track->update($data);

        return new TrackResource($track->load(['listener:id,name', 'genre:id,title,slug']));
    }

    public function destroy(Request $request, Track $track)
    {
        abort_if($track->listener_id !== $request->user()->id, 403, 'Доступ запрещён');
        $track->delete();
        return response()->json(['message' => 'Удалено']);
    }
}
