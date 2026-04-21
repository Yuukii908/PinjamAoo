@extends('layouts.app')

@section('content')

<h1 class="text-xl mb-4">Edit Barang</h1>

<form method="POST" action="{{ route('admin.alat.update', $alat->id) }}">
    @csrf
    @method('PUT')

    <input type="text" name="nama_alat"
        value="{{ $alat->nama_alat }}"
        class="w-full p-3 mb-4 bg-gray-700 rounded">

    <select name="kategori_id"
        class="w-full p-3 mb-4 bg-gray-700 rounded">

        @foreach($kategori as $k)
        <option value="{{ $k->id }}"
            {{ $alat->kategori_id == $k->id ? 'selected' : '' }}>
            {{ $k->nama_kategori }}
        </option>
        @endforeach

    </select>

    <input type="number" name="stok"
        value="{{ $alat->stok }}"
        class="w-full p-3 mb-4 bg-gray-700 rounded">

    <button class="bg-green-600 px-4 py-2 rounded">
        Update
    </button>

</form>

@endsection