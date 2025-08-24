<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-6xl mx-auto">
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                {{ session('error') }}
            </div>
        @endif

        <h1 class="text-2xl font-bold mb-4">👋 Selamat datang, {{ $member->name }}</h1>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white p-4 rounded shadow">
                <h2 class="text-lg font-semibold">Total Buku</h2>
                <p class="text-2xl">{{ $totalBooks }}</p>
            </div>
            <div class="bg-white p-4 rounded shadow">
                <h2 class="text-lg font-semibold">Total Anggota</h2>
                <p class="text-2xl">{{ $totalMembers }}</p>
            </div>
            <div class="bg-white p-4 rounded shadow">
                <h2 class="text-lg font-semibold">Total Peminjaman</h2>
                <p class="text-2xl">{{ $totalPeminjaman }}</p>
            </div>
        </div>

        <div class="flex gap-2">
            <a href="/books" class="bg-blue-500 text-white px-4 py-2 rounded">📚 Kelola Buku</a>
            <a href="/members" class="bg-blue-500 text-white px-4 py-2 rounded">👥 Kelola Anggota</a>
            <a href="/peminjaman" class="bg-green-500 text-white px-4 py-2 rounded">📜 Lihat Peminjaman</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded">🚪 Logout</button>
            </form>
        </div>
    </div>
</body>
</html>
