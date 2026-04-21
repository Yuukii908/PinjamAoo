<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Peminjaman;
use App\Models\Alat;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    // =========================
    // 📌 USER: HALAMAN PINJAM
    // =========================
    public function indexUser()
    {
        $alat = Alat::all();
        return view('user.peminjaman', compact('alat'));
    }

    // =========================
    // 📌 USER: AJUKAN PINJAM
    // =========================
    public function pinjam(Request $request)
    {
        $request->validate([
            'alat_id' => 'required',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
        ]);

        $alat = Alat::findOrFail($request->alat_id);

        // ✅ CEK STOK
        if ($request->jumlah > $alat->stok) {
            return back()->with('error', 'Stok tidak cukup!');
        }

        // ✅ SIMPAN (status masih menunggu)
        Peminjaman::create([
            'user_id' => Auth::id(),
            'alat_id' => $request->alat_id,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'menunggu'
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Pengajuan berhasil, tunggu approval admin');
    }

    // =========================
    // 📌 ADMIN: LIHAT SEMUA
    // =========================
    public function indexAdmin()
    {
        $peminjaman = Peminjaman::with('user', 'alat')->latest()->get();

        return view('admin.peminjaman', compact('peminjaman'));
    }

    // =========================
    // 📌 ADMIN: APPROVE
    // =========================
    public function approve($id)
    {
        $peminjaman = Peminjaman::with('alat')->findOrFail($id);

        // ❗ kalau sudah diproses, jangan di-approve lagi
        if ($peminjaman->status != 'menunggu') {
            return back()->with('error', 'Sudah diproses');
        }

        $alat = $peminjaman->alat;
        $jumlah = (int) $peminjaman->jumlah;

        // ✅ CEK STOK LAGI
        if ($alat->stok < $jumlah) {
            return back()->with('error', 'Stok tidak cukup!');
        }

        // ✅ KURANGI STOK
        $alat->decrement('stok', $jumlah);

        // ✅ UPDATE STATUS
        $peminjaman->update([
            'status' => 'disetujui'
        ]);

        return back()->with('success', 'Peminjaman disetujui');
    }

    // =========================
    // 📌 ADMIN: TOLAK
    // =========================
    public function tolak($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // ❗ kalau sudah diproses
        if ($peminjaman->status != 'menunggu') {
            return back()->with('error', 'Sudah diproses');
        }

        $peminjaman->update([
            'status' => 'ditolak'
        ]);

        return back()->with('success', 'Peminjaman ditolak');
    }
}