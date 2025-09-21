<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital - Daftar Peminjaman</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background: linear-gradient(120deg, #e0e7ff 0%, #f3f4f6 100%);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeIn {
            animation: fadeIn 0.7s cubic-bezier(.4,0,.2,1) forwards;
        }
        @keyframes float {
            0% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0); }
        }
        .animate-float {
            animation: float 2.5s ease-in-out infinite;
        }
        .card-hover {
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .card-hover:hover {
            transform: scale(1.04) translateY(-6px);
            box-shadow: 0 12px 24px rgba(80, 80, 200, 0.12);
        }
        .btn-hover {
            transition: transform 0.2s, background 0.2s;
        }
        .btn-hover:hover {
            transform: scale(1.08);
            background: #6366f1;
            color: #fff;
        }
        .table-row-hover:hover {
            background: #eef2ff;
            transition: background 0.2s;
        }
        .table-container {
            max-height: 400px; /* Batasi tinggi tabel */
            overflow-y: auto; /* Hanya tabel yang dapat discroll jika terlalu panjang */
        }
    </style>
</head>
<body class="font-sans">
    @include('partials.navbar')

    @if(auth()->check() && auth()->user()?->role === 'admin')
        <div class="min-h-screen flex flex-col pt-20 px-1 sm:px-4">
            <!-- Header -->
            <div class="w-full max-w-6xl mx-auto text-center py-8 animate-fadeIn">
                <div class="flex justify-center mb-4">
                    <i class="fas fa-scroll text-5xl text-indigo-700 animate-float"></i>
                </div>
                <h1 class="text-3xl font-extrabold text-indigo-700 mb-2 animate-fadeIn">Daftar Peminjaman Buku</h1>
                <p class="text-lg text-gray-600 animate-fadeIn">Riwayat dan status peminjaman buku perpustakaan digital.</p>
            </div>

            <!-- Flash Messages -->
            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded animate-fadeIn w-full max-w-3xl mx-auto">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded animate-fadeIn w-full max-w-3xl mx-auto">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Daftar Peminjaman -->
            <div class="bg-white p-8 rounded-xl shadow-xl card-hover animate-fadeIn w-full max-w-5xl mx-auto mb-8">
                <h2 class="text-xl font-semibold text-indigo-700 mb-4">Daftar Peminjaman</h2>
                <div class="table-container">
                    <table class="w-full rounded-xl">
                        <thead class="bg-indigo-100 sticky top-0">
                            <tr>
                                <th class="p-3 text-left">Judul Buku</th>
                                <th class="p-3 text-left">Peminjam</th>
                                <th class="p-3 text-left">Tanggal Pinjam</th>
                                <th class="p-3 text-left">Tanggal Kembali (Rencana)</th>
                                <th class="p-3 text-left">Tanggal Kembali (Aktual)</th>
                                <th class="p-3 text-left">Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($peminjaman as $p)
                                <tr class="border-t table-row-hover">
                                    <td class="p-3">{{ $p->book->title }}</td>
                                    <td class="p-3">{{ $p->member->name }}</td>
                                    <td class="p-3">{{ $p->borrow_date }}</td>
                                    <td class="p-3">{{ $p->return_date_planned }}</td>
                                    <td class="p-3">{{ $p->return_date ?? '-' }}</td>
                                    <td class="p-3">Rp {{ number_format($p->fine, 2, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-3 text-center text-gray-500">Belum ada data peminjaman</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <div class="min-h-screen flex flex-col justify-center items-center px-4">
            <h1 class="text-3xl font-bold text-red-600">Akses Ditolak</h1>
            <p class="text-lg text-gray-600 mt-2">Halaman ini hanya untuk admin.</p>
            <a href="{{ route('login') }}" class="mt-4 text-indigo-600 hover:text-indigo-800 font-semibold">Login sebagai Admin</a>
        </div>
    @endif
</body>
</html>