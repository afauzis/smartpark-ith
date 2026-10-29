<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Mengarahkan ke file dashboard.blade.php yang sudah kamu buat
    public function index()
    {
        return view('dashboard');
    }

    // Halaman khusus kontrol admin
    public function adminControl()
    {
        return view('admin.control');
    }
}