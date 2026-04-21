@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-semibold mb-6">Dashboard</h1>



<div class="grid md:grid-cols-3 gap-6">

@foreach(\App\Models\Alat::where('stok','>',0)->get() as $a)
<div class="bg-gray-800 p-5 rounded-xl">

    <h3 class="text-lg font-semibold">{{ $a->nama_alat }}</h3>

    <p class="text-gray-400 text-sm">
        {{ $a->kategori->nama_kategori }}
    </p>

    <p class="text-sm mt-2">
        Stok: <span class="text-green-400">{{ $a->stok }}</span>
    </p>

    <a href="{{ route('user.peminjaman') }}?alat_id={{ $a->id }}"
       class="block mt-4 text-center bg-indigo-600 p-2 rounded">
        Pinjam
    </a>

</div>
@endforeach

</div>

<h2 class="text-xl font-semibold mt-8 mb-4">Status Peminjaman</h2>

<div class="bg-gray-800 p-6 rounded-xl">

<table class="w-full text-left">

<thead class="border-b border-gray-700 text-gray-400">
<tr>
    <th class="py-2">Barang</th>
    <th>Jumlah</th>
    <th>Status</th>
</tr>
</thead>

<tbody>

@forelse($peminjaman as $p)
<tr class="border-b border-gray-700">

    <td class="py-2">{{ $p->alat->nama_alat }}</td>
    <td>{{ $p->jumlah }}</td>

    <td>
        @if($p->status == 'menunggu')
            <span class="bg-yellow-500 text-black px-2 py-1 rounded text-sm">
                Pending
            </span>
        @elseif($p->status == 'disetujui')
            <span class="bg-green-500 px-2 py-1 rounded text-sm">
                Disetujui
            </span>
        @else
            <span class="bg-red-500 px-2 py-1 rounded text-sm">
                Ditolak
            </span>
        @endif
    </td>

</tr>
@empty
<tr>
    <td colspan="3" class="text-center text-gray-400 py-4">
        Belum ada peminjaman
    </td>
</tr>
@endforelse

</tbody>

</table>

</div>

@endsection