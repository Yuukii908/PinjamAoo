<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 🔥 ambil jumlah request menunggu
            $notif = Peminjaman::where('status', 'menunggu')->count();

        if ($user->role == 'admin') {
            return view('admin.dashboard', compact('notif'));
        }

        if ($user->role == 'peminjam') {

         $peminjaman = Peminjaman::with('alat')
        ->where('user_id', Auth::id())
        ->latest()
        ->get();

        return view('user.dashboard', compact('peminjaman'));    
        }

        return view('dashboard');
    }
}