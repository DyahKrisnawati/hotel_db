<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // ===== ADMIN HARDCODE =====
        if (
            $request->email === 'admin@gmail.com' &&
            $request->password === 'pswd123'
        ) {
            $admin = User::where('email', 'admin@gmail.com')->first();

            if (!$admin) {
                $admin = User::create([
                    'name' => 'Admin',
                    'email' => 'admin@gmail.com',
                    'password' => Hash::make('pswd123'),
                ]);
            }

            $token = $admin->createToken('admin-token')->plainTextToken;

            return response()->json([
                'token' => $token,
                'role'  => 'admin'
            ], 200);
        }

        // ===== USER BIASA =====
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Login gagal'
            ], 401);
        }

        $token = $request->user()->createToken('user-token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'role'  => 'user'
        ], 200);
    }
}
