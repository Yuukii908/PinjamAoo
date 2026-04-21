@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-semibold mb-6">Manajemen Barang</h1>

<!-- FORM TAMBAH -->
<div class="bg-gray-800 p-6 rounded-xl mb-6 max-w-lg">

<form method="POST" action="{{ route('admin.alat.store') }}">
    @csrf

    <input type="text" name="nama_alat"
        placeholder="Nama Barang"
        class="w-full p-3 rounded bg-gray-700 mb-4" required>

    <select name="kategori_id"
        class="w-full p-3 rounded bg-gray-700 mb-4" required>

        @foreach($kategori as $k)
        <option value="{{ $k->id }}">
            {{ $k->nama_kategori }}
        </option>
        @endforeach

    </select>

    <input type="number" name="stok"
        placeholder="Stok"
        class="w-full p-3 rounded bg-gray-700 mb-4" required>

    <button class="bg-indigo-600 px-4 py-2 rounded">
        Tambah
    </button>

</form>

</div>

<!-- LIST -->
<div class="bg-gray-800 p-6 rounded-xl">

<table class="w-full text-left">
<thead class="border-b border-gray-700 text-gray-400">
<tr>
    <th>Nama</th>
    <th>Kategori</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
@foreach($alat as $a)
<tr class="border-b border-gray-700">

<td>{{ $a->nama_alat }}</td>
<td>{{ $a->kategori->nama_kategori }}</td>
<td>{{ $a->stok }}</td>

<td class="flex gap-2">

<a href="{{ route('admin.alat.edit', $a->id) }}"
    class="bg-yellow-500 px-3 py-1 rounded">
    Edit
</a>

<form action="{{ route('admin.alat.destroy', $a->id) }}" method="POST">
    @csrf
    @method('DELETE')

    <button onclick="return confirm('Hapus?')"
        class="bg-red-500 px-3 py-1 rounded">
        Hapus
    </button>
</form>

</td>

</tr>
@endforeach
</tbody>
</table>

</div>

@endsection