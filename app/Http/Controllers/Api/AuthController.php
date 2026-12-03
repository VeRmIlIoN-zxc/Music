<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\ListenerResource;
use App\Models\Listener;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
        public function register(RegisterRequest $request)
    {
        $listener = Listener::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = $listener->createToken('api')->plainTextToken;

        return response()->json([
            'user'  => new ListenerResource($listener),
            'token' => $token,
        ], 201);
    }

    public function login(LoginRequest $request)
    {
        $listener = Listener::where('email', $request->email)->first();

        if (!$listener || !Hash::check($request->password, $listener->password)) {
            return response()->json([
                'message' => 'Неверные учётные данные',
                'code'    => 'INVALID_CREDENTIALS',
            ], 422);
        }

        $token = $listener->createToken('api')->plainTextToken;

        return response()->json([
            'user'  => new ListenerResource($listener),
            'token' => $token,
        ]);
    }
}
