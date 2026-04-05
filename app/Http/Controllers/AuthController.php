<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //
    public function register(Request $request) {
        $data = $request-> validate([
            'name' => 'required|string',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|min:6',
        ]);
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
        return response()->json(['message'=>'Inscription réussie','user'=> $user],201);
    }
    public function login(Request $request) {
        $credentials = $request-> validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        if(!$token = auth('api')->attempt($credentials)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
        return response()->json(['token' => $token]);
    }
    public function me() {
        return response()->json(auth('api')->user());
    }
    public function logout() {
        auth('api')->logout();
        return response()->json(['message' => 'Successfully logged out']);
    }
}
