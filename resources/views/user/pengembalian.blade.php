@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-semibold mb-6">Pengembalian Barang</h1>

@if(session('success'))
<div class="bg-green-500/20 text-green-400 p-3 rounded mb-4">
    {{ session('success') }}
</div>
@endif

<div class="space-y-4">

@foreach($peminjaman as $p)

<div class="bg-gray-800 p-5 rounded-xl flex justify-between items-center">

    <div>
        <p class="font-semibold text-lg">{{ $p->alat->nama_alat }}</p>
        <p class="text-gray-400 text-sm">
            Batas: {{ $p->tanggal_kembali }}
        </p>
    </div>

    <form action="{{ route('user.kembalikan', $p->id) }}" method="POST">
        @csrf
        <button class="bg-blue-500 px-4 py-2 rounded hover:bg-blue-600">
            Kembalikan
        </button>
    </form>

</div>

@endforeach

</div>

@endsection