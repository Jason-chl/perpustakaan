<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital - Admin Dashboard</title>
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
    </style>
</head>
<body class="font-sans">
    @include('partials.navbar')

    @if(auth()->check() && auth()->user()?->role === 'admin')
        <div class="min-h-screen flex flex-col pt-20 px-4">
            <!-- Header -->
            <div class="w-full max-w-3xl mx-auto text-center py-8 animate-fadeIn">
                <div class="flex justify-center mb-4">
                    <i class="fas fa-book-open text-5xl text-indigo-700 animate-float"></i>
                </div>
                <h1 class="text-4xl font-extrabold text-indigo-700 mb-2 animate-fadeIn">Perpustakaan Digital</h1>
                <p class="text-lg text-gray-600 animate-fadeIn">Selamat datang, <span class="font-semibold text-indigo-600">{{ auth()->user()?->name ?? 'Admin' }}</span>!</p>
            </div>

            <!-- Alerts -->
            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded animate-fadeIn w-full max-w-2xl mx-auto">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded animate-fadeIn w-full max-w-2xl mx-auto">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 w-full max-w-4xl mx-auto mb-12">
                <div class="bg-white p-8 rounded-xl shadow-xl card-hover animate-fadeIn flex flex-col items-center" style="animation-delay: 0.1s;">
                    <i class="fas fa-book text-4xl text-indigo-600 mb-2 animate-float"></i>
                    <h2 class="text-lg font-semibold text-gray-700 mb-1">Total Buku</h2>
                    <p class="text-3xl font-bold text-indigo-600">{{ $totalBooks ?? 0 }}</p>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-xl card-hover animate-fadeIn flex flex-col items-center" style="animation-delay: 0.2s;">
                    <i class="fas fa-users text-4xl text-green-600 mb-2 animate-float"></i>
                    <h2 class="text-lg font-semibold text-gray-700 mb-1">Total Anggota</h2>
                    <p class="text-3xl font-bold text-green-600">{{ $totalMembers ?? 0 }}</p>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-xl card-hover animate-fadeIn flex flex-col items-center" style="animation-delay: 0.3s;">
                    <i class="fas fa-scroll text-4xl text-purple-600 mb-2 animate-float"></i>
                    <h2 class="text-lg font-semibold text-gray-700 mb-1">Total Peminjaman</h2>
                    <p class="text-3xl font-bold text-purple-600">{{ $totalPeminjaman ?? 0 }}</p>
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