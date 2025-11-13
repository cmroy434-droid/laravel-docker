<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $r)
    {
        $data = $r->validate([
            'name'=>'required|string|max:100',
            'email'=>'required|email|unique:users',
            'password'=>'required|min:8',
            'role'=>'required|in:admin,sales_rep'
        ]);
        $user = User::create([
            'name'=>$data['name'],
            'email'=>$data['email'],
            'password'=>bcrypt($data['password']),
            'role'=>$data['role']
        ]);
        $token = $user->createToken('api')->plainTextToken;
        return response()->json(['token'=>$token], 201);
    }

    public function login(Request $r)
    {
        $r->validate(['email'=>'required|email','password'=>'required']);
        if (!Auth::attempt($r->only('email','password'))) {
            return response()->json(['message'=>'Invalid credentials'], 401);
        }
        $token = $r->user()->createToken('api')->plainTextToken;
        return response()->json(['token'=>$token]);
    }
}
