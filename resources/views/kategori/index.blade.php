@extends('layouts.app')

@section('content')

<div class="flex justify-between mb-6">
    <h1 class="text-2xl font-semibold">Kategori</h1>
    <a href="/kategori/create" class="bg-indigo-600 px-4 py-2 rounded-lg">Tambah</a>
</div>

<div class="bg-gray-800 p-6 rounded-xl">

<table class="w-full">
<thead class="text-gray-400 border-b border-gray-700">
<tr>
    <th class="py-3 text-left">No</th>
    <th>Nama Kategori</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
@foreach($kategori as $k)
<tr class="border-b border-gray-700 hover:bg-gray-700">
    <td class="py-3">{{ $loop->iteration }}</td>
    <td>{{ $k->nama_kategori }}</td>
    <td class="flex gap-2">
        <a href="/kategori/{{ $k->id }}/edit" class="bg-yellow-500 px-3 py-1 rounded">Edit</a>

        <form action="/kategori/{{ $k->id }}" method="POST">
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