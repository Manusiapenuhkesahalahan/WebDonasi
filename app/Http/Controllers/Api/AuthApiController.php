<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PeranRole;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthApiController extends Controller
{
    public function register(Request $request)
    {
        $v = $request->validate([
            'nama'       => 'required|max:100',
            'email'      => 'required|email|max:100|unique:pengguna,email',
            'password'   => 'required|min:8|confirmed',
            'no_telepon' => 'nullable|max:15',
        ]);

        $peran = PeranRole::where('nama_peran', 'donatur')->firstOrFail();

        $user = User::create($v + ['peran_id' => $peran->id]);

        return response()->json([
            'token' => $user->createToken('mobile')->plainTextToken,
            'user'  => $user,
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Email atau password salah.'], 401);
        }

        return response()->json([
            'token' => $user->createToken('mobile')->plainTextToken,
            'user'  => $user,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Berhasil keluar.']);
    }
}
