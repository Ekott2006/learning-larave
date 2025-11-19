<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    protected array $passwordRule = ["password" => "required|min:6"];

    public function register(Request $request)
    {
        $request->validate([
            "email" => "required|email|unique:users",
            "name" => "required|min:3|max:255",
            ...$this->passwordRule
        ]);
        User::create([
            "email" => $request->email,
            "name" => $request->name,
            "password" => bcrypt($request->password),
        ]);
        return response()->noContent();
    }

    public function login(Request $request)
    {
        $request->validate([
            "email" => "required|email",
            ...$this->passwordRule
        ]);
        if (!Auth::attempt($request->all())) {
            return response(null, 401);
        }
        $user = User::where('email', $request->email)->first();

        return response()->json([
            "token" => $user->createToken("token")->plainTextToken
        ]);
    }

    public function logout(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return response(null, 401);
        }
        $user->currentAccessToken()->delete();
        return response()->noContent();
    }
}
