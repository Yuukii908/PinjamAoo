@extends('layouts.app')

@section('content')

<h1 class="text-2xl mb-4">Manajemen Kategori</h1>

{{-- ALERT --}}
@if(session('success'))
<div class="bg-green-500 text-black p-2 mb-3 rounded">
    {{ session('success') }}
</div>
@endif

{{-- FORM TAMBAH --}}
<form action="{{ route('admin.kategori.store') }}" method="POST" class="mb-6">
    @csrf
    <input type="text" name="nama_kategori"
        class="border p-2 rounded"
        placeholder="Nama kategori" required>

    <button class="bg-blue-500 text-white px-3 py-2 rounded">
        Tambah
    </button>
</form>

{{-- TABLE --}}
<table class="w-full border border-gray-700 rounded-xl overflow-hidden">

<thead>
<tr class="bg-gray-700 text-gray-300">
    <th class="p-2">Nama</th>
    <th class="p-2">Aksi</th>
</tr>
</thead>

<tbody>
@foreach($kategori as $k)
<tr class="border-b border-gray-800 hover:bg-gray-700 transition">
    <td class="p-2">{{ $k->nama_kategori }}</td>

    <td class="p-2 flex gap-2">

        {{-- EDIT --}}
        <a href="{{ route('admin.kategori.edit', $k->id) }}"
            class="bg-yellow-400 px-2 py-1 rounded">
            Edit
        </a>

        {{-- DELETE --}}
        <form action="{{ route('admin.kategori.destroy', $k->id) }}"
              method="POST"
              onsubmit="return confirm('Yakin hapus?')">
            @csrf
            @method('DELETE')

            <button class="bg-red-500 text-white px-2 py-1 rounded">
                Hapus
            </button>
        </form>

    </td>
</tr>
@endforeach
</tbody>

</table>

@endsection