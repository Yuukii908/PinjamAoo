@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-semibold mb-6">Ajukan Peminjaman</h1>

{{-- 🔔 NOTIFIKASI --}}
@if(session('success'))
<div class="bg-green-500/20 border border-green-500 text-green-400 p-3 rounded mb-4">
    {{ session('success') }}
</div>
@endif

<div class="bg-gray-800 p-6 rounded-xl max-w-lg">

<form method="POST" action="{{ route('user.pinjam') }}">
    @csrf

    {{-- NAMA (READONLY) --}}
    <label class="block text-sm text-gray-400 mb-1">Nama</label>
    <input type="text" value="{{ auth()->user()->name }}"
        class="w-full p-3 rounded bg-gray-700 mb-4" readonly>

    {{-- PILIH BARANG --}}
    <label class="block text-sm text-gray-400 mb-1">Barang</label>
    <select name="alat_id" class="w-full p-3 rounded bg-gray-700 mb-4" required>
        @foreach($alat as $a)
        <option value="{{ $a->id }}">
            {{ $a->nama_alat }} (stok: {{ $a->stok }})
        </option>
        @endforeach
    </select>

    {{-- JUMLAH --}}
    <label class="block text-sm text-gray-400 mb-1">Jumlah</label>
    <input type="number" name="jumlah" min="1"
        class="w-full p-3 rounded bg-gray-700 mb-4" required>

    {{-- TANGGAL PINJAM --}}
    <label class="block text-sm text-gray-400 mb-1">Tanggal Pinjam</label>
    <input type="date" name="tanggal_pinjam"
        class="w-full p-3 rounded bg-gray-700 mb-4" required>

    {{-- TANGGAL KEMBALI --}}
    <label class="block text-sm text-gray-400 mb-1">Tanggal Kembali</label>
    <input type="date" name="tanggal_kembali"
        class="w-full p-3 rounded bg-gray-700 mb-4" required>

    <button class="w-full bg-indigo-600 hover:bg-indigo-700 p-3 rounded">
        Ajukan Peminjaman
    </button>

</form>

</div>

@endsection