<?php

namespace App\Http\Controllers;

use App\Models\Admin;

class AdminController extends Controller
{
    public function pending()
    {
        return Admin::where('status', 'pending')->get();
    }

    public function approve($id)
    {
        Admin::findOrFail($id)->update(['status' => 'approved']);
        return ['msg' => "Akun berhasil disetujui"];
    }

    public function reject($id)
    {
        Admin::findOrFail($id)->update(['status' => 'rejected']);
        return ['msg' => "Akun ditolak"];
    }
    
}
