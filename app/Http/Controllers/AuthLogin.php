<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthLogin extends Controller
{
    public function signup(Request $request) {
        $valid = Validator::make($request->all(), [
            'username' => 'required|unique:users,username|min:3|max:32',
            'password' => 'required|min:6|max:16'
        ]);

        if ($valid->fails()) {
            return response()->json($valid->errors(),401);
        }

        User::create([
            'username' => $request['username'],
            'password' => Hash::make($request['password']),
            'role_id' => '3',
            'last_login_at' => Carbon::now()
        ]);

        $user = User::where('username', $request['username'])->first();
        // dd($user);
        return response()->json([
            'status' => 'berhasil',
            'token' => $user->createToken('user_signup')->plainTextToken
        ],201);
    }

    public function signin(Request $request) {

        $valid = Validator::make($request->all(), [
            'username' => 'required',
            'password' => 'required'
        ]);
        // dd('im here');
        if ($valid->fails()) {
            return response()->json($valid->errors(),401);
        } elseif (!Auth::attempt($request->all())) {
            return response()->json([
                'status' => 'tidak valid',
                'mesasge' => 'nama pengguna atau password salah'
            ],401);
        }

        $user = User::where('username', $request->username)->first();
        $user->tokens()->delete();
        return response()->json([
            'status' => 'berhasil',
            'token' => $user->createToken('user_signin')->plainTextToken
        ]);
    }
}
