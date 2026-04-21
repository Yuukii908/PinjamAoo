<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    // 📌 tampil + list + form
    public function index()
    {
       $kategori = Kategori::latest()->get();
            return view('admin.kategori', compact('kategori'));
    }

    // 📌 simpan
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required'
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori
        ]);

        return back()->with('success', 'Kategori berhasil ditambahkan');
    }

    // =========================
    // 📌 EDIT (AMBIL DATA)
    // =========================
    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('admin.kategori_edit', compact('kategori'));
    }

    // =========================
    // 📌 UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required'
        ]);

        $kategori = Kategori::findOrFail($id);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diupdate');
    }

    // 📌 hapus
   public function destroy($id)
{
    $kategori = Kategori::findOrFail($id);

    if ($kategori->alat()->count() > 0) {
        return back()->with('error', 'Kategori masih digunakan!');
    }

    $kategori->delete();

    return back()->with('success', 'Kategori berhasil dihapus');
}
}