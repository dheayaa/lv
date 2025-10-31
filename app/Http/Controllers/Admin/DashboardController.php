<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // 🔒 Cek apakah user sudah login dan dia admin
        if (!Auth::check() || Auth::user()->is_admin != 1) {
            return redirect()->route('admin.login');
        }

        // ✅ Kirim data user ke view
        $admin = Auth::user();

        // 🔹 View-nya mengarah ke file resources/views/admin/index.blade.php
        return view('admin.index', compact('admin'));
    }
}
