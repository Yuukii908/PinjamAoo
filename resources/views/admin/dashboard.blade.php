@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-semibold mb-6">Dashboard Admin</h1>

@php
$notif = \App\Models\Peminjaman::where('status','menunggu')->count();
@endphp

@if($notif > 0)
<div class="bg-yellow-500/20 border border-yellow-500 p-4 rounded mb-4">
    🔔 Ada {{ $notif }} peminjaman menunggu persetujuan
</div>
@endif

@if(session('success'))
<div class="bg-green-500 p-3 rounded mb-4">
    {{ session('success') }}
</div>
@endif

<!-- 🔥 CARD -->
<div class="grid md:grid-cols-4 gap-6 mb-8">

<div class="bg-gray-800 p-5 rounded-xl">
    <p class="text-gray-400">User</p>
    <h2 class="text-2xl font-bold">{{ \App\Models\User::count() }}</h2>
</div>

<div class="bg-gray-800 p-5 rounded-xl">
    <p class="text-gray-400">Alat</p>
    <h2 class="text-2xl font-bold">{{ \App\Models\Alat::count() }}</h2>
</div>

<div class="bg-gray-800 p-5 rounded-xl">
    <p class="text-gray-400">Peminjaman</p>
    <h2 class="text-2xl font-bold">{{ \App\Models\Peminjaman::count() }}</h2>
</div>

<div class="bg-indigo-600 p-5 rounded-xl">
    <p>Denda</p>
    <h2 class="text-2xl font-bold">Rp 0</h2>
</div>

</div>

<!-- 🔥 TABEL PERSETUJUAN -->
<div class="bg-gray-800 p-6 rounded-xl">

<h2 class="text-lg font-semibold mb-4">Permintaan Peminjaman</h2>

<table class="w-full">

<thead class="text-gray-400 border-b border-gray-700">
<tr>
    <th class="py-3 text-left">User</th>
    <th>Alat</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>


<tbody>

@foreach(\App\Models\Peminjaman::latest()->get() as $p)
<tr class="border-b border-gray-700">

<td class="py-3">{{ $p->user->name }}</td>
<td>{{ $p->alat->nama_alat }}</td>

<td>
@if($p->status == 'menunggu')
    <span class="bg-yellow-500 px-2 py-1 rounded text-black">Menunggu</span>
@elseif($p->status == 'disetujui')
    <span class="bg-green-500 px-2 py-1 rounded">Disetujui</span>
@else
    <span class="bg-red-500 px-2 py-1 rounded">Ditolak</span>
    
@endif
</td>

<td>
@if($p->status == 'menunggu')

   <a href="{{ route('admin.approve', $p->id) }}"
        class="bg-green-500 px-3 py-1 rounded">
            Approve
    </a>

    <a href="{{ route('admin.tolak', $p->id) }}"
        class="bg-red-500 px-3 py-1 rounded">
            Tolak
    </a>

@else
    <span class="text-gray-500 text-sm">Tidak ada aksi</span>
@endif
</td>

</tr>
@endforeach

</tbody>

</table>

</div>



@endsection