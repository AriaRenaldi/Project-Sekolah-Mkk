<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class AdminAuthController extends Controller
{
    public function login(Request $request)
    {
        try {
            Log::info('🔐 Admin login attempt', ['email' => $request->email]);

            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required',
                'level' => 'required|in:super_admin,admin,kasir'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Cari admin berdasarkan email dan level
            $admin = Admin::where('email', $request->email)
                        ->where('level', $request->level)
                        ->first();

            if (!$admin) {
                Log::warning('❌ Admin not found', ['email' => $request->email, 'level' => $request->level]);
                return response()->json([
                    'success' => false,
                    'message' => 'Admin tidak ditemukan'
                ], 404);
            }

            // Cek status
            if ($admin->status !== 'approved') {
                Log::warning('🚫 Account not approved', ['email' => $request->email, 'status' => $admin->status]);
                return response()->json([
                    'success' => false,
                    'status' => $admin->status,
                    'message' => $admin->status === 'pending' 
                        ? 'Akun menunggu persetujuan super admin' 
                        : 'Akun ditolak'
                ], 403);
            }

            // Cek kunci akun
            if ($admin->is_locked) {
                Log::warning('🔒 Account locked', ['email' => $request->email]);
                return response()->json([
                    'success' => false,
                    'message' => 'Akun terkunci. Hubungi super admin.'
                ], 423);
            }

            // Cek password
            if (!Hash::check($request->password, $admin->password)) {
                // Increment login attempts
                $admin->increment('login_attempts');
                
                // Kunci akun jika attempt > 3
                if ($admin->login_attempts >= 3) {
                    $admin->update(['is_locked' => true]);
                    Log::warning('🔒 Account locked due to failed attempts', ['email' => $request->email]);
                    
                    return response()->json([
                        'success' => false,
                        'message' => 'Akun terkunci karena terlalu banyak percobaan gagal. Hubungi super admin.'
                    ], 423);
                }

                Log::warning('❌ Invalid password', ['email' => $request->email]);
                return response()->json([
                    'success' => false,
                    'message' => 'Password salah. Percobaan ' . $admin->login_attempts . '/3'
                ], 401);
            }

            // Reset login attempts on successful login
            $admin->update([
                'login_attempts' => 0,
                'is_locked' => false,
                'last_login' => now()
            ]);

            // Create token
            $token = $admin->createToken('admin-auth-token')->plainTextToken;

            Log::info('✅ Admin login successful', ['email' => $request->email, 'level' => $admin->level]);

            return response()->json([
                'success' => true,
                'message' => 'Login berhasil!',
                'admin' => [
                    'id' => $admin->id,
                    'name' => $admin->name,
                    'username' => $admin->username,
                    'email' => $admin->email,
                    'phone' => $admin->phone,
                    'bio' => $admin->bio,
                    'photo_url' => $admin->photo_url,
                    'level' => $admin->level,
                    'status' => $admin->status,
                    'last_login' => $admin->last_login
                ],
                'token' => $token
            ]);

        } catch (\Exception $e) {
            Log::error('🚨 Admin login error', [
                'error' => $e->getMessage(),
                'email' => $request->email
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat login'
            ], 500);
        }
    }

    public function register(Request $request)
    {
        try {
            Log::info('👤 Admin registration attempt', ['email' => $request->email]);

            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'username' => 'required|string|unique:admin,username',
                'email' => 'required|email|unique:admin,email',
                'password' => 'required|min:6|confirmed',
                'phone' => 'nullable|string|max:20',
                'level' => 'required|in:super_admin,admin,kasir'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            $admin = Admin::create([
                'name' => $request->name,
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'phone' => $request->phone,
                'level' => $request->level,
                'status' => $request->level === 'super_admin' ? 'approved' : 'pending',
                'login_attempts' => 0,
                'is_locked' => false
            ]);

            Log::info('✅ Admin registration successful', ['email' => $request->email, 'level' => $admin->level]);

            return response()->json([
                'success' => true,
                'message' => $admin->level === 'super_admin' 
                    ? 'Registrasi berhasil!' 
                    : 'Registrasi berhasil! Menunggu persetujuan super admin.',
                'admin' => [
                    'id' => $admin->id,
                    'name' => $admin->name,
                    'username' => $admin->username,
                    'email' => $admin->email,
                    'phone' => $admin->phone,
                    'level' => $admin->level,
                    'status' => $admin->status
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('🚨 Admin registration error', [
                'error' => $e->getMessage(),
                'email' => $request->email
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat registrasi'
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();
            
            Log::info('👋 Admin logout successful', ['admin_id' => $request->user()->id]);
            
            return response()->json([
                'success' => true,
                'message' => 'Logout berhasil'
            ]);
        } catch (\Exception $e) {
            Log::error('🚨 Admin logout error', ['error' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat logout'
            ], 500);
        }
    }

    public function getProfile(Request $request)
    {
        try {
            $admin = $request->user();
            
            Log::info('📋 Fetching admin profile', ['admin_id' => $admin->id]);
            
            return response()->json([
                'success' => true,
                'admin' => [
                    'id' => $admin->id,
                    'name' => $admin->name,
                    'username' => $admin->username,
                    'email' => $admin->email,
                    'phone' => $admin->phone,
                    'bio' => $admin->bio,
                    'photo_url' => $admin->photo_url,
                    'level' => $admin->level,
                    'status' => $admin->status,
                    'last_login' => $admin->last_login,
                    'created_at' => $admin->created_at,
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('❌ Failed to load admin profile: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat profil'
            ], 500);
        }
    }
}