@extends('layouts.app')

@section('content')

<h1>Edit Kategori</h1>

<form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="nama_kategori"
        value="{{ $kategori->nama_kategori }}"
        class="border p-2 mb-3">

    <button class="bg-green-500 text-white px-3 py-2">
        Update
    </button>
</form>

@endsection