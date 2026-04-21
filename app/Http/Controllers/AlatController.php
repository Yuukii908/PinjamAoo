<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use Illuminate\Http\Request;

class AlatController extends Controller
{
    public function index()
    {
        $alat = Alat::with('kategori')->get();
        return view('alat.index', compact('alat'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        return view('alat.create', compact('kategori'));
    }

   public function store(Request $request)
{
    $request->validate([
        'nama_alat' => 'required',
        'kategori_id' => 'required',
        'stok' => 'required|integer'
    ]);

    Alat::create([
        'nama_alat' => $request->nama_alat,
        'kategori_id' => $request->kategori_id,
        'stok' => $request->stok,
        'kondisi' => 'baik'
    ]);

    return redirect()->route('admin.alat.index')
        ->with('success', 'Alat berhasil ditambahkan');
}

    public function edit($id)
    {
        $alat = Alat::findOrFail($id);
        $kategori = Kategori::all();
        return view('alat.edit', compact('alat', 'kategori'));
    }

   public function update(Request $request, $id)
{
    $request->validate([
        'nama_alat' => 'required',
        'kategori_id' => 'required',
        'stok' => 'required|integer'
    ]);

    $alat = Alat::findOrFail($id);

    $alat->update([
        'nama_alat' => $request->nama_alat,
        'kategori_id' => $request->kategori_id,
        'stok' => $request->stok,
    ]);

    return redirect()->route('admin.alat.index')
        ->with('success', 'Alat berhasil diupdate');
}

    public function destroy($id)
    {
        Alat::destroy($id);
        return redirect('/admin/alat')->with('success', 'Alat berhasil dihapus');
    }

    public function show($id)
    {
        $alat = Alat::with('kategori')->findOrFail($id);
        return view('alat.show', compact('alat'));
    }
}