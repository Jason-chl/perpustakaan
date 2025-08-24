<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Kelola Buku</title>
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

        <h1 class="text-2xl font-bold mb-4">👋 Selamat datang, {{ auth()->user()->name }}</h1>
        <p class="mb-6 text-gray-700">Kelola daftar buku di perpustakaan:</p>

        <!-- Form Tambah Buku -->
        <div class="bg-white p-6 rounded shadow mb-6">
            <h2 class="text-xl font-semibold mb-4">Tambah Buku Baru</h2>
            <form method="POST" action="{{ route('books.store') }}">
                @csrf
                <div class="mb-4">
                    <label for="title" class="block text-sm font-medium text-gray-700">Judul</label>
                    <input type="text" name="title" id="title" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                </div>
                <div class="mb-4">
                    <label for="author" class="block text-sm font-medium text-gray-700">Penulis</label>
                    <input type="text" name="author" id="author" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                </div>
                <div class="mb-4">
                    <label for="stock" class="block text-sm font-medium text-gray-700">Stok</label>
                    <input type="number" name="stock" id="stock" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" min="0" required>
                </div>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Tambah Buku</button>
            </form>
        </div>

        <!-- Daftar Buku -->
        <h2 class="text-xl font-semibold mb-4">Daftar Buku Tersedia</h2>
        <table class="w-full bg-white rounded shadow">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-2 text-left">Judul</th>
                    <th class="p-2 text-left">Penulis</th>
                    <th class="p-2 text-left">Stok</th>
                    <th class="p-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    <tr class="border-t">
                        <td class="p-2">{{ $book->title }}</td>
                        <td class="p-2">{{ $book->author ?? '-' }}</td>
                        <td class="p-2">{{ $book->stock }}</td>
                        <td class="p-2 text-center flex justify-center gap-2">
                            <button onclick="openShowModal({{ $book->id }}, '{{ $book->title }}', '{{ $book->author ?? '-' }}', {{ $book->stock }})" class="bg-green-500 text-white px-3 py-1 rounded text-sm">Lihat</button>
                            <button onclick="openEditModal({{ $book->id }}, '{{ $book->title }}', '{{ $book->author ?? '' }}', {{ $book->stock }})" class="bg-yellow-500 text-white px-3 py-1 rounded text-sm">Edit</button>
                            <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus buku ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-2 text-center text-gray-500">Belum ada data buku</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Modal untuk Lihat Buku -->
        <div id="showModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center hidden">
            <div class="bg-white p-6 rounded shadow-lg w-full max-w-md">
                <h2 class="text-xl font-bold mb-4">Detail Buku</h2>
                <p><strong>Judul:</strong> <span id="showBookTitle"></span></p>
                <p><strong>Penulis:</strong> <span id="showBookAuthor"></span></p>
                <p><strong>Stok:</strong> <span id="showBookStock"></span></p>
                <div class="flex justify-end mt-4">
                    <button type="button" onclick="closeShowModal()" class="bg-gray-500 text-white px-4 py-2 rounded">Tutup</button>
                </div>
            </div>
        </div>

        <!-- Modal untuk Edit Buku -->
        <div id="editModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center hidden">
            <div class="bg-white p-6 rounded shadow-lg w-full max-w-md">
                <h2 class="text-xl font-bold mb-4">Edit Buku</h2>
                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="book_id" id="editBookId">
                    <div class="mb-4">
                        <label for="editTitle" class="block text-sm font-medium text-gray-700">Judul</label>
                        <input type="text" name="title" id="editTitle" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div class="mb-4">
                        <label for="editAuthor" class="block text-sm font-medium text-gray-700">Penulis</label>
                        <input type="text" name="author" id="editAuthor" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    </div>
                    <div class="mb-4">
                        <label for="editStock" class="block text-sm font-medium text-gray-700">Stok</label>
                        <input type="number" name="stock" id="editStock" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" min="0" required>
                    </div>
                    <div class="flex justify-end">
                        <button type="button" onclick="closeEditModal()" class="bg-gray-500 text-white px-4 py-2 rounded mr-2">Batal</button>
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="mt-4 flex gap-2">
            <a href="/peminjaman" class="bg-green-500 text-white px-4 py-2 rounded">📜 Lihat Peminjaman</a>
            <a href="/members" class="bg-blue-500 text-white px-4 py-2 rounded">👥 Kelola Anggota</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded">🚪 Logout</button>
            </form>
        </div>
    </div>

    <script>
        function openShowModal(id, title, author, stock) {
            document.getElementById('showBookTitle').innerText = title;
            document.getElementById('showBookAuthor').innerText = author;
            document.getElementById('showBookStock').innerText = stock;
            document.getElementById('showModal').classList.remove('hidden');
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
            document.getElementById('editForm').action = `/books/${id}`;
            document.getElementById('editModal').classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
            document.getElementById('editBookId').value = '';
            document.getElementById('editTitle').value = '';
            document.getElementById('editAuthor').value = '';
            document.getElementById('editStock').value = '';
        }
    </script>
</body>
</html>
