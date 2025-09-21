<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Kelola Buku</title>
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
            box-shadow: 0 12px 24px rgba(80,80,200,0.12);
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
                    <i class="fas fa-book-open text-5xl text-indigo-700 animate-float"></i>
                </div>
                <h1 class="text-3xl font-extrabold text-indigo-700 mb-2 animate-fadeIn">Kelola Buku Perpustakaan</h1>
                <p class="text-lg text-gray-600 animate-fadeIn">Manajemen koleksi buku perpustakaan digital.</p>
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

            <!-- Modal Tambah Buku -->
            <div id="addBookModal" class="modal-bg hidden" role="dialog" aria-modal="true" aria-labelledby="addBookModalTitle">
                <div class="modal-content relative">
                    <button id="closeAddBookModalBtn" class="absolute top-2 right-2 text-gray-400 hover:text-red-500 text-xl font-bold" aria-label="Tutup modal">&times;</button>
                    <h2 id="addBookModalTitle" class="text-xl font-semibold mb-4 text-indigo-700">Tambah Buku Baru</h2>
                    <form method="POST" action="{{ route('books.store') }}">
                        @csrf
                        <div class="mb-4">
                            <label for="addTitle" class="block text-sm font-medium text-gray-700">Judul</label>
                            <input type="text" name="title" id="addTitle" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                        </div>
                        <div class="mb-4">
                            <label for="addAuthor" class="block text-sm font-medium text-gray-700">Penulis</label>
                            <input type="text" name="author" id="addAuthor" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div class="mb-4">
                            <label for="addStock" class="block text-sm font-medium text-gray-700">Stok</label>
                            <input type="number" name="stock" id="addStock" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" min="0" required>
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="closeAddBookModal()" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg font-semibold btn-hover" aria-label="Batal">Batal</button>
                            <button type="submit" class="bg-indigo-500 text-white px-4 py-2 rounded-lg font-semibold btn-hover" aria-label="Tambah buku">Tambah Buku</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Daftar Buku -->
            <div class="bg-white p-8 rounded-xl shadow-xl card-hover animate-fadeIn w-full max-w-5xl mx-auto mb-8">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-semibold text-indigo-700">Daftar Buku Tersedia</h2>
                    <button onclick="openAddBookModal()" class="bg-indigo-500 text-white px-6 py-2 rounded-lg font-semibold shadow btn-hover flex items-center gap-2" aria-label="Tambah buku baru">
                        <i class="fas fa-plus"></i> Tambah Buku
                    </button>
                </div>
                <div class="table-container">
                    <table class="w-full rounded-xl">
                        <thead class="bg-indigo-100 sticky top-0">
                            <tr>
                                <th class="p-3 text-left">Judul</th>
                                <th class="p-3 text-left">Penulis</th>
                                <th class="p-3 text-left">Stok</th>
                                <th class="p-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($books as $book)
                                <tr class="border-t table-row-hover">
                                    <td class="p-3">{{ $book->title }}</td>
                                    <td class="p-3">{{ $book->author ?? '-' }}</td>
                                    <td class="p-3">{{ $book->stock }}</td>
                                    <td class="p-3 text-center flex justify-center gap-2">
                                        <button onclick="openShowModal({{ $book->id }}, '{{ $book->title }}', '{{ $book->author ?? '-' }}', {{ $book->stock }})" class="bg-green-100 text-green-700 px-3 py-1 rounded-lg text-sm font-semibold btn-hover" aria-label="Lihat detail buku">Lihat</button>
                                        <button onclick="openEditModal({{ $book->id }}, '{{ $book->title }}', '{{ $book->author ?? '' }}', {{ $book->stock }})" class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-lg text-sm font-semibold btn-hover" aria-label="Edit buku">Edit</button>
                                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus buku ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-100 text-red-700 px-3 py-1 rounded-lg text-sm font-semibold btn-hover" aria-label="Hapus buku">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-3 text-center text-gray-500">Belum ada data buku</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Modal untuk Lihat Buku -->
            <div id="showModal" class="modal-bg hidden" role="dialog" aria-modal="true" aria-labelledby="showModalTitle">
                <div class="modal-content relative">
                    <button id="closeShowModalBtn" class="absolute top-2 right-2 text-gray-400 hover:text-red-500 text-xl font-bold" aria-label="Tutup modal">&times;</button>
                    <h2 id="showModalTitle" class="text-xl font-semibold mb-4 text-indigo-700">Detail Buku</h2>
                    <p><strong>Judul:</strong> <span id="showBookTitle"></span></p>
                    <p><strong>Penulis:</strong> <span id="showBookAuthor"></span></p>
                    <p><strong>Stok:</strong> <span id="showBookStock"></span></p>
                    <div class="flex justify-end mt-4">
                        <button type="button" onclick="closeShowModal()" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg font-semibold btn-hover" aria-label="Tutup modal">Tutup</button>
                    </div>
                </div>
            </div>

            <!-- Modal untuk Edit Buku -->
            <div id="editModal" class="modal-bg hidden" role="dialog" aria-modal="true" aria-labelledby="editModalTitle">
                <div class="modal-content relative">
                    <button id="closeEditModalBtn" class="absolute top-2 right-2 text-gray-400 hover:text-red-500 text-xl font-bold" aria-label="Tutup modal">&times;</button>
                    <h2 id="editModalTitle" class="text-xl font-semibold mb-4 text-indigo-700">Edit Buku</h2>
                    <form id="editForm" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="book_id" id="editBookId">
                        <div class="mb-4">
                            <label for="editTitle" class="block text-sm font-medium text-gray-700">Judul</label>
                            <input type="text" name="title" id="editTitle" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                        </div>
                        <div class="mb-4">
                            <label for="editAuthor" class="block text-sm font-medium text-gray-700">Penulis</label>
                            <input type="text" name="author" id="editAuthor" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div class="mb-4">
                            <label for="editStock" class="block text-sm font-medium text-gray-700">Stok</label>
                            <input type="number" name="stock" id="editStock" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" min="0" required>
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="closeEditModal()" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg font-semibold btn-hover" aria-label="Batal">Batal</button>
                            <button type="submit" class="bg-indigo-500 text-white px-4 py-2 rounded-lg font-semibold btn-hover" aria-label="Simpan perubahan">Simpan</button>
                        </div>
                    </form>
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
        // Modal Tambah Buku
        function openAddBookModal() {
            document.getElementById('addBookModal').classList.remove('hidden');
            document.getElementById('addTitle').focus();
        }
        function closeAddBookModal() {
            document.getElementById('addBookModal').classList.add('hidden');
            document.getElementById('addTitle').value = '';
            document.getElementById('addAuthor').value = '';
            document.getElementById('addStock').value = '';
        }

        document.getElementById('addBookModal').addEventListener('click', (e) => {
            if (e.target === document.getElementById('addBookModal')) {
                closeAddBookModal();
            }
        });
        document.getElementById('closeAddBookModalBtn').addEventListener('click', closeAddBookModal);

        function openShowModal(id, title, author, stock) {
            document.getElementById('showBookTitle').innerText = title;
            document.getElementById('showBookAuthor').innerText = author;
            document.getElementById('showBookStock').innerText = stock;
            document.getElementById('showModal').classList.remove('hidden');
            document.getElementById('closeShowModalBtn').focus();
        }

        function closeShowModal() {
            document.getElementById('showModal').classList.add('hidden');
            document.getElementById('showBookTitle').innerText = '';
            document.getElementById('showBookAuthor').innerText = '';
            document.getElementById('showBookStock').innerText = '';
        }

        function openEditModal(id, title, author, stock) {
            document.getElementById('editBookId').value = id;
            document.getElementById('editTitle').value = title;
            document.getElementById('editAuthor').value = author;
            document.getElementById('editStock').value = stock;
            document.getElementById('editForm').action = `{{ route('books.update', ':id') }}`.replace(':id', id);
            document.getElementById('editModal').classList.remove('hidden');
            document.getElementById('closeEditModalBtn').focus();
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
            document.getElementById('editBookId').value = '';
            document.getElementById('editTitle').value = '';
            document.getElementById('editAuthor').value = '';
            document.getElementById('editStock').value = '';
        }

        // Close modals on click outside
        document.getElementById('showModal').addEventListener('click', (e) => {
            if (e.target === document.getElementById('showModal')) {
                closeShowModal();
            }
        });
        document.getElementById('editModal').addEventListener('click', (e) => {
            if (e.target === document.getElementById('editModal')) {
                closeEditModal();
            }
        });

        // Close modals on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeShowModal();
                closeEditModal();
                closeAddBookModal();
            }
        });

        // Close buttons for modals
        document.getElementById('closeShowModalBtn').addEventListener('click', closeShowModal);
        document.getElementById('closeEditModalBtn').addEventListener('click', closeEditModal);
    </script>
</body>
</html>