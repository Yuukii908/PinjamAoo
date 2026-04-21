<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    // ================= USER =================
    public function index()
    {
        $peminjaman = Peminjaman::with('alat')
            ->where('user_id', Auth::id())
            ->where('status', 'disetujui')
            ->get();

        return view('user.pengembalian', compact('peminjaman'));
    }

    // ================= ADMIN =================
    public function indexAdmin()
{
    $data = Pengembalian::with('peminjaman.user','peminjaman.alat')->latest()->get();

    return view('admin.pengembalian', compact('data'));
}

    // ================= PROSES =================
    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::with('alat')->findOrFail($id);

        // 🔒 keamanan
        if ($peminjaman->user_id != Auth::id()) {
            abort(403);
        }

        if ($peminjaman->status == 'dikembalikan') {
            return back()->with('error', 'Barang sudah dikembalikan');
        }

        $alat = $peminjaman->alat;

        $today = Carbon::now();
        $batas = Carbon::parse($peminjaman->tanggal_kembali);

        $denda = 0;

        if ($today->gt($batas)) {
            $hariTelat = $batas->diffInDays($today);
            $denda = $hariTelat * 10000;
        }

        Pengembalian::create([
            'peminjaman_id' => $peminjaman->id,
            'tanggal_dikembalikan' => $today,
            'denda' => $denda
        ]);

        $peminjaman->update([
            'status' => 'dikembalikan'
        ]);

        // 🔥 stok kembali
        $alat->increment('stok');

        return back()->with('success', 'Barang dikembalikan. Denda: Rp ' . number_format($denda));
    }
}