@extends('layouts.app')

@section('content')

<div class="flex justify-between mb-6">
    <h1 class="text-2xl font-semibold">Alat</h1>
    <a href="{{ route('admin.alat.create') }}"class="bg-indigo-600 px-4 py-2 rounded-lg">Tambah</a>
</div>

<div class="bg-gray-800 p-6 rounded-xl">

<table class="w-full">
<thead class="text-gray-400 border-b border-gray-700">
<tr>
    <th class="py-3 text-left">Nama</th>
    <th>Kategori</th>
    <th>Stok</th>
    <th>Kondisi</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
@foreach($alat as $a)
<tr class="border-b border-gray-700 hover:bg-gray-700">
    <td class="py-3">{{ $a->nama_alat }}</td>
    <td>{{ $a->kategori->nama_kategori }}</td>
    <td>{{ $a->stok }}</td>
    <td>{{ $a->kondisi }}</td>

    <td class="flex gap-2">
        <a href="{{ route('admin.alat.edit', $a->id) }}" class="bg-yellow-500 px-3 py-1 rounded">Edit</a>

        <form action="{{ route('admin.alat.destroy', $a->id) }}" method="POST">
            @csrf @method('DELETE')
            <button class="bg-red-500 px-3 py-1 rounded">Hapus</button>
        </form>
    </td>
</tr>
@endforeach
</tbody>

</table>

</div>

@endsection