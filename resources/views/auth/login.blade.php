<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>
body {
    background: radial-gradient(circle at top, #1e1b4b, #020617);
}
</style>

</head>

<body class="flex items-center justify-center min-h-screen px-4 text-white">

<div class="w-full max-w-md bg-gray-900/80 backdrop-blur-xl p-8 rounded-2xl shadow-2xl">

    <!-- TITLE -->
    <h1 class="text-3xl font-bold text-center mb-4 tracking-wide text-white">
    Pinjam Dulu
</h1>

    <!-- ERROR -->
    @if(session('error'))
        <div class="bg-red-500 p-2 mb-4 rounded">
            {{ session('error') }}
        </div>
    @endif

    <!-- FORM -->
    <form method="POST" action="/login">
        @csrf

        <input type="email" name="email" placeholder="Email"
            class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 focus:outline-none focus:border-pink-500">

        <input type="password" name="password" placeholder="Password"
            class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 focus:outline-none focus:border-pink-500">

        <button type="submit"
            class="w-full bg-pink-600 hover:bg-pink-700 transition 
p-4 rounded-xl font-semibold text-white">
            Login
        </button>
    </form>

    <!-- FOOTER -->
    <p class="text-center text-gray-400 text-sm mt-4">
        Sistem Peminjaman Alat
    </p>

</div>

</body>
</html>