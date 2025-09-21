<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital - Kelola Anggota</title>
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
        .modal-bg {
            background: rgba(0,0,0,0.3);
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            z-index: 40;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .modal-content {
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 12px 32px rgba(80,80,200,0.18);
            padding: 2rem;
            max-width: 400px;
            width: 100%;
            animation: fadeIn 0.5s;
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
                    <i class="fas fa-users text-5xl text-indigo-700 animate-float"></i>
                </div>
                <h1 class="text-3xl font-extrabold text-indigo-700 mb-2 animate-fadeIn">Kelola Anggota Perpustakaan</h1>
                <p class="text-lg text-gray-600 animate-fadeIn">Manajemen anggota perpustakaan digital dengan.</p>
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

            <!-- Modal Form Tambah Anggota -->
            <div id="modalBg" class="modal-bg hidden" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
                <div class="modal-content relative">
                    <button id="closeModalBtn" class="absolute top-2 right-2 text-gray-400 hover:text-red-500 text-xl font-bold" aria-label="Tutup modal">&times;</button>
                    <h2 id="modalTitle" class="text-xl font-semibold mb-4 text-indigo-700">Tambah Anggota Baru</h2>
                    <form method="POST" action="{{ route('members.store') }}">
                        @if ($errors->any())
                            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                                <ul class="list-disc pl-5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        @csrf
                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-gray-700">Nama</label>
                            <input type="text" name="name" id="name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                        </div>
                        <div class="mb-4">
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" name="email" id="email" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="block text-sm font-medium text-gray-700">Kata Sandi</label>
                            <input type="password" name="password" id="password" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                        </div>
                        <div class="mb-4">
                            <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
                            <select name="role" id="role" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                                <option value="member">Member</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <button type="submit" class="bg-indigo-500 text-white px-6 py-2 rounded-lg font-semibold shadow btn-hover w-full flex items-center justify-center gap-2">
                            <i class="fas fa-user-plus"></i> Tambah Anggota
                        </button>
                    </form>
                </div>
            </div>

            <!-- Daftar Anggota -->
            <div class="bg-white p-8 rounded-xl shadow-xl card-hover animate-fadeIn w-full max-w-5xl mx-auto mb-8">
                <h2 class="text-xl font-semibold text-indigo-700 mb-4">Daftar Anggota</h2>
                <div class="table-container">
                    <table class="w-full rounded-xl">
                        <thead class="bg-indigo-100 sticky top-0">
                            <tr>
                                <th class="p-3 text-left">Nama</th>
                                <th class="p-3 text-left">Email</th>
                                <th class="p-3 text-left">Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($members as $member)
                                <tr class="border-t table-row-hover">
                                    <td class="p-3">{{ $member->name }}</td>
                                    <td class="p-3">{{ $member->email }}</td>
                                    <td class="p-3">{{ $member->role }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="p-3 text-center text-gray-500">Belum ada data anggota</td>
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

    <script>
        function openModal() {
            document.getElementById('modalBg').classList.remove('hidden');
            document.getElementById('closeModalBtn').focus();
        }

        function closeModal() {
            document.getElementById('modalBg').classList.add('hidden');
            document.getElementById('name').value = '';
            document.getElementById('email').value = '';
            document.getElementById('password').value = '';
            document.getElementById('role').value = 'member';
        }

        document.getElementById('modalBg').addEventListener('click', (e) => {
            if (e.target === document.getElementById('modalBg')) {
                closeModal();
            }
        });

        document.getElementById('closeModalBtn').addEventListener('click', closeModal);

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeModal();
            }
        });
    </script>
</body>
</html>