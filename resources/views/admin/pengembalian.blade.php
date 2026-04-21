@extends('layouts.app')

@section('content')

<h1 class="text-2xl mb-6">Data Pengembalian</h1>

<div class="bg-gray-800 p-6 rounded-xl">

<table class="w-full text-left">

<thead class="border-b border-gray-700 text-gray-400">
<tr>
    <th>User</th>
    <th>Alat</th>
    <th>Tanggal</th>
    <th>Denda</th>
</tr>
</thead>

<tbody>
@foreach($data as $d)
<tr class="border-b border-gray-700">

<td>{{ $d->peminjaman->user->name }}</td>
<td>{{ $d->peminjaman->alat->nama_alat }}</td>
<td>{{ $d->tanggal_dikembalikan }}</td>
<td class="text-red-400">Rp {{ number_format($d->denda) }}</td>

</tr>
@endforeach
</tbody>

</table>

</div>

@endsection