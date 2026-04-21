@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-semibold mb-6">Permintaan Peminjaman</h1>

<div class="bg-gray-800 p-6 rounded-xl shadow">

<table class="w-full text-left">

<thead class="border-b border-gray-700 text-gray-400">
<tr>
    <th class="py-3">User</th>
    <th>Alat</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

@foreach($peminjaman as $p)
<tr class="border-b border-gray-700 hover:bg-gray-700">

<td class="py-3">{{ $p->user->name }}</td>

<td>{{ $p->alat->nama_alat }}</td>

<td>
@if($p->status == 'menunggu')
    <span class="bg-yellow-500 text-black px-2 py-1 rounded text-sm">Menunggu</span>
@elseif($p->status == 'disetujui')

    <span class="bg-green-500 px-2 py-1 rounded text-sm">Disetujui</span>
@else
    <span class="bg-red-500 px-2 py-1 rounded text-sm">Ditolak</span>
@endif
</td>

<td class="space-x-2">

@if($p->status == 'menunggu')

    <a href="{{ route('admin.approve', $p->id) }}"
        class="bg-green-500 px-3 py-1 rounded text-sm hover:bg-green-600">
            Approve
    </a>

    <a href="{{ route('admin.tolak', $p->id) }}"
        class="bg-red-500 px-3 py-1 rounded text-sm hover:bg-red-600">
            Tolak
    </a>

@endif

</td>

</tr>
@endforeach

</tbody>

</table>

</div>

@endsection