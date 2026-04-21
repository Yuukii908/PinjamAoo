@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-semibold mb-6">Tambah Barang</h1>

@if($errors->any())
<div class="bg-red-500 text-white p-3 rounded mb-4">
    {{ implode(', ', $errors->all()) }}
</div>
@endif

<div class="bg-gray-800 p-6 rounded-xl">

<form action="/admin/alat" method="POST">
    @csrf

    <!-- Nama Barang -->
    <div class="mb-4">
        <label class="block mb-1">Nama Barang</label>
        <input type="text" name="nama_alat"
            class="w-full p-2 rounded bg-gray-700 border border-gray-600">
    </div>

    <!-- Kategori -->
    <div class="mb-4">
        <label class="block mb-1">Kategori</label>
        <select name="kategori_id"
            class="w-full p-2 rounded bg-gray-700 border border-gray-600">

            @foreach(\App\Models\Kategori::all() as $k)
                <option value="{{ $k->id }}">
                    {{ $k->nama_kategori }}
                </option>
            @endforeach

        </select>
    </div>

    <!-- Stok -->
    <div class="mb-4">
        <label class="block mb-1">Stok</label>
        <input type="number" name="stok"
            class="w-full p-2 rounded bg-gray-700 border border-gray-600">
    </div>

    <div class="mb-4">
        <label class="block mb-1">Kondisi</label>
        <select name="kondisi"
            class="w-full p-2 rounded bg-gray-700 border border-gray-600">
        
        <option value="baik">Baik</option>
        <option value="rusak">Rusak</option>

        </select>
    </div>

    <button class="bg-indigo-600 px-4 py-2 rounded hover:bg-indigo-700">
        Simpan
    </button>

</div>

</form>

</div>

@endsection