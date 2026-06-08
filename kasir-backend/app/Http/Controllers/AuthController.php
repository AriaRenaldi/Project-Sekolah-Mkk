<?php
// app/Http/Controllers/AuthController.php
namespace App\Http\Controllers;

use App\Models\Admin; // Gunakan model Kasir
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // ... method login yang sudah diperbaiki ...

// app/Http/Controllers/AuthController.php

public function register(Request $request)
{
    $validator = Validator::make($request->all(), [
        'username' => 'required|string|max:255|unique:users',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:6',
        'level' => 'required|in:super_admin,kasir',
        'photo' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal',
            'errors' => $validator->errors()
        ], 422);
    }

    try {
        $userData = [
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'level' => $request->level,
            'status' => 'pending' // Menunggu persetujuan admin
        ];

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $filename = time() . '_' . Str::slug($request->username) . '.' . $photo->getClientOriginalExtension();
            $photo->storeAs('public/profiles', $filename);
            $userData['photo'] = $filename;
        }

        $user = User::create($userData);

        // Log untuk admin (opsional)
        \Log::info('User registered and waiting approval', [
            'user_id' => $user->id,
            'username' => $user->username,
            'level' => $user->level
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil! Akun menunggu persetujuan admin.',
            'data' => [
                'id' => $user->id,
                'username' => $user->username,
                'email' => $user->email,
                'level' => $user->level,
                'status' => $user->status
            ]
        ], 201);

    } catch (\Exception $e) {
        \Log::error('Registration error: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan server'
        ], 500);
    }
}
    // ... method logout ...
// app/Http/Controllers/AuthController.php
public function login(Request $request)
{
    $validator = Validator::make($request->all(), [
        'email' => 'required|email',
        'password' => 'required|string|min:6',
        'level' => 'required|string|in:super_admin,kasir'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal',
            'errors' => $validator->errors()
        ], 422);
    }

    // Cari user
    $user = Kasir::where('email', $request->email)
                ->where('level', $request->level)
                ->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json([
            'success' => false,
            'message' => 'Email atau password salah'
        ], 401);
    }

    // Generate token
    $token = $user->createToken('auth-token')->plainTextToken;

    return response()->json([
        'success' => true,
        'message' => 'Login berhasil',
        'user' => [
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username ?? $user->name,
            'email' => $user->email,
            'level' => $user->level
        ],
        'token' => $token
    ], 200);
}

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil'
        ]);
    }
}