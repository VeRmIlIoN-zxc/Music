<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ListenerResource;
use App\Models\Listener;

class ListenerController extends Controller
{
    public function index()
    {
        return ListenerResource::collection(Listener::paginate(10));
    }

    public function show(Listener $listener)
    {
        return new ListenerResource($listener);
    }
}
