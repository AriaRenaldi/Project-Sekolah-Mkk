<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function getProfile()
    {
        try {
            $admin = auth()->user();
            
            Log::info('📋 Fetching admin profile', ['admin_id' => $admin->id]);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $admin->id,
                    'name' => $admin->name,
                    'email' => $admin->email,
                    'username' => $admin->username,
                    'phone' => $admin->phone,
                    'bio' => $admin->bio,
                    'photo_url' => $admin->photo_url ? Storage::url($admin->photo_url) : null,
                    'level' => $admin->level,
                    'status' => $admin->status,
                    'created_at' => $admin->created_at,
                    'last_login' => $admin->last_login,
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('❌ Failed to load profile: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load profile'
            ], 500);
        }
    }

    public function updateProfile(Request $request)
    {
        try {
            $admin = auth()->user();

            Log::info('🔄 Updating admin profile', ['admin_id' => $admin->id]);

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:admin,email,' . $admin->id,
                'username' => 'required|string|unique:admin,username,' . $admin->id,
                'phone' => 'nullable|string|max:20',
                'bio' => 'nullable|string|max:500',
            ]);

            $admin->update($validated);

            Log::info('✅ Profile updated successfully', ['admin_id' => $admin->id]);

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully',
                'data' => $admin
            ]);
        } catch (\Exception $e) {
            Log::error('❌ Failed to update profile: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to update profile'
            ], 500);
        }
    }

    public function changePassword(Request $request)
    {
        try {
            $admin = auth()->user();

            Log::info('🔐 Changing password', ['admin_id' => $admin->id]);

            $validated = $request->validate([
                'current_password' => ['required', 'current_password'],
                'new_password' => ['required', 'confirmed', Rules\Password::defaults()],
            ]);

            $admin->update([
                'password' => Hash::make($validated['new_password'])
            ]);

            Log::info('✅ Password changed successfully', ['admin_id' => $admin->id]);

            return response()->json([
                'success' => true,
                'message' => 'Password changed successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('❌ Failed to change password: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to change password'
            ], 500);
        }
    }

    public function uploadPhoto(Request $request)
    {
        try {
            Log::info('🔄 Starting photo upload process');

            $admin = auth()->user();
            Log::info('👤 Admin attempting upload', ['admin_id' => $admin->id, 'name' => $admin->name]);

            // Validasi
            if (!$request->hasFile('photo')) {
                Log::error('❌ No file in request');
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada file yang diupload'
                ], 400);
            }

            $file = $request->file('photo');
            Log::info('📁 File info', [
                'name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'type' => $file->getMimeType()
            ]);

            // Validasi tipe file
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
            if (!in_array($file->getMimeType(), $allowedTypes)) {
                Log::error('❌ Invalid file type', ['type' => $file->getMimeType()]);
                return response()->json([
                    'success' => false,
                    'message' => 'Format file tidak didukung. Gunakan JPG, PNG, atau GIF.'
                ], 400);
            }

            // Validasi ukuran file (max 2MB)
            if ($file->getSize() > 2 * 1024 * 1024) {
                Log::error('❌ File too large', ['size' => $file->getSize()]);
                return response()->json([
                    'success' => false,
                    'message' => 'Ukuran file terlalu besar. Maksimal 2MB.'
                ], 400);
            }

            // Hapus foto lama jika ada
            if ($admin->photo_url && Storage::exists($admin->photo_url)) {
                Storage::delete($admin->photo_url);
                Log::info('🗑️ Deleted old photo', ['path' => $admin->photo_url]);
            }

            // Simpan file baru
            $fileName = 'profile-' . $admin->id . '-' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('profile-photos', $fileName, 'public');
            
            Log::info('💾 Photo stored successfully', [
                'file_name' => $fileName,
                'storage_path' => $path
            ]);

            // Update admin record
            $admin->photo_url = $path;
            $admin->save();

            $photoUrl = Storage::url($path);
            Log::info('✅ Photo upload completed', ['photo_url' => $photoUrl]);

            return response()->json([
                'success' => true,
                'message' => 'Photo uploaded successfully',
                'data' => [
                    'photo_url' => $photoUrl
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('❌ Photo upload failed', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to upload photo: ' . $e->getMessage()
            ], 500);
        }
    }

    public function deletePhoto()
    {
        try {
            $admin = auth()->user();

            Log::info('🗑️ Deleting admin photo', ['admin_id' => $admin->id]);

            if ($admin->photo_url) {
                if (Storage::exists($admin->photo_url)) {
                    Storage::delete($admin->photo_url);
                    Log::info('✅ Photo file deleted', ['path' => $admin->photo_url]);
                }
                
                $admin->photo_url = null;
                $admin->save();
            }

            Log::info('✅ Photo deleted successfully', ['admin_id' => $admin->id]);

            return response()->json([
                'success' => true,
                'message' => 'Photo deleted successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('❌ Failed to delete photo: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete photo'
            ], 500);
        }
    }

    public function deleteAccount()
    {
        try {
            $admin = auth()->user();

            Log::info('🗑️ Deleting admin account', ['admin_id' => $admin->id]);

            // Hapus foto profil jika ada
            if ($admin->photo_url && Storage::exists($admin->photo_url)) {
                Storage::delete($admin->photo_url);
            }

            // Hapus admin
            $admin->delete();

            Log::info('✅ Account deleted successfully', ['admin_id' => $admin->id]);

            return response()->json([
                'success' => true,
                'message' => 'Account deleted successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('❌ Failed to delete account: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete account'
            ], 500);
        }
    }
}