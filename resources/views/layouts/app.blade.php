<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>PinjamApp</title>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://unpkg.com/feather-icons"></script>

</head>

<body class="bg-gray-900 text-gray-100">

<div class="flex">

    <!-- SIDEBAR -->
    <aside class="w-64 h-screen bg-gray-950 flex flex-col">

        <div class="p-6 text-xl font-bold text-indigo-400">
            PinjamApp
        </div>

       <nav class="flex-1 px-4 space-y-2">

<a href="/dashboard" class="flex items-center gap-3 p-3 hover:bg-gray-800 rounded">
    Dashboard
</a>

{{-- 🔥 ADMIN --}}
@if(auth()->check() && auth()->user()->role == 'admin')

<a href="/admin/kategori" class="flex items-center gap-3 p-3 hover:bg-gray-800 rounded">
    Kategori
</a>

<a href="/admin/alat" class="flex items-center gap-3 p-3 hover:bg-gray-800 rounded">
    Alat
</a>

<a href="/admin/peminjaman" class="flex items-center gap-3 p-3 hover:bg-gray-800 rounded">
    Peminjaman

    {{-- 🔔 NOTIF BADGE --}}
    @if(isset($notif) && $notif > 0)
        <span class="bg-red-500 text-white px-2 rounded-full text-xs">
            {{ $notif }}
        </span>
    @endif
</a>

<a href="/admin/pengembalian" class="flex items-center gap-3 p-3 hover:bg-gray-800 rounded">
    Pengembalian
</a>

@endif

{{-- 🔥 USER --}}
@if(auth()->check() && auth()->user()->role == 'peminjam')

<a href="/user/peminjaman" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-800">
    <i data-feather="repeat"></i> Peminjaman
</a>

<a href="/user/pengembalian" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-800">
    <i data-feather="refresh-ccw"></i> Pengembalian
</a>

@endif

</nav>

        <div class="p-4 border-t border-gray-800">
            <form method="POST" action="/logout">
                @csrf
                <button class="w-full bg-indigo-600 hover:bg-indigo-700 p-2 rounded-lg">
                    Logout
                </button>
            </form>
        </div>

    </aside>

    <!-- CONTENT -->
    <main class="flex-1 p-6">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-lg font-semibold">Welcome</h1>
            <span>{{ auth()->user()->name ?? 'User' }}</span>
        </div>

        @yield('content')

    </main>

</div>

<script>
feather.replace()
</script>

</body>
</html>