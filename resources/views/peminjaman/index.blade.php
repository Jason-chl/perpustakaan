<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Peminjaman</title>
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

        <h1 class="text-2xl font-bold mb-4">Daftar Peminjaman</h1>
        <table class="w-full bg-white rounded shadow">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-2 text-left">Judul Buku</th>
                    <th class="p-2 text-left">Peminjam</th>
                    <th class="p-2 text-left">Tanggal Pinjam</th>
                    <th class="p-2 text-left">Tanggal Kembali (Rencana)</th>
                    <th class="p-2 text-left">Tanggal Kembali (Aktual)</th>
                    <th class="p-2 text-left">Denda</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($peminjaman as $p)
                    <tr class="border-t">
                        <td class="p-2">{{ $p->book->title }}</td>
                        <td class="p-2">{{ $p->member->name }}</td>
                        <td class="p-2">{{ $p->borrow_date }}</td>
                        <td class="p-2">{{ $p->return_date_planned }}</td>
                        <td class="p-2">{{ $p->return_date ?? '-' }}</td>
                        <td class="p-2">Rp {{ number_format($p->fine, 2, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-2 text-center text-gray-500">Belum ada data peminjaman</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4 flex gap-2">
            <a href="/books" class="bg-blue-500 text-white px-4 py-2 rounded">📚 Kelola Buku</a>
            <a href="/members" class="bg-blue-500 text-white px-4 py-2 rounded">👥 Kelola Anggota</a>
            <a href="/dashboard" class="bg-gray-500 text-white px-4 py-2 rounded">⬅ Kembali ke Dashboard</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded">🚪 Logout</button>
            </form>
        </div>
    </div>
</body>
</html>
