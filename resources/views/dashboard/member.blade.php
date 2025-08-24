<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Member Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-5xl mx-auto">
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

        <h1 class="text-3xl font-bold mb-6">👤 Halo, {{ auth()->user()->name }}</h1>

        <h2 class="text-2xl font-semibold mb-4">📖 Buku Tersedia</h2>
        <div class="grid grid-cols-2 gap-4">
            @foreach ($books as $book)
                <div class="bg-white p-4 shadow rounded">
                    <h3 class="font-bold">{{ $book->title }}</h3>
                    <p>Penulis: {{ $book->author }}</p>
                    <p>Stock: {{ $book->stock }}</p>
                    @if ($book->stock > 0)
                        <button onclick="openModal({{ $book->id }}, '{{ $book->title }}')" class="bg-blue-500 text-white px-4 py-2 rounded mt-2">Pinjam</button>
                    @else
                        <p class="text-red-500 mt-2">Stok habis</p>
                    @endif
                </div>
            @endforeach
        </div>

        <h2 class="text-2xl font-semibold mt-8 mb-4">📜 Riwayat Peminjaman</h2>
        <table class="w-full bg-white rounded shadow">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-2 text-left">Judul Buku</th>
                    <th class="p-2 text-left">Tanggal Pinjam</th>
                    <th class="p-2 text-left">Tanggal Kembali (Rencana)</th>
                    <th class="p-2 text-left">Tanggal Kembali (Aktual)</th>
                    <th class="p-2 text-left">Denda</th>
                    <th class="p-2 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($peminjaman as $p)
                    <tr class="border-t">
                        <td class="p-2">{{ $p->book->title }}</td>
                        <td class="p-2">{{ $p->borrow_date }}</td>
                        <td class="p-2">{{ $p->return_date_planned }}</td>
                        <td class="p-2">
                            @if ($p->return_date)
                                {{ $p->return_date }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="p-2">Rp {{ number_format($p->fine, 2, ',', '.') }}</td>
                        <td class="p-2">
                            @if (!$p->return_date)
                                <form method="POST" action="{{ route('peminjaman.return', $p->id) }}">
                                    @csrf
                                    <button type="submit" class="bg-green-500 text-white px-4 py-1 rounded">Kembalikan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <form method="POST" action="{{ route('logout') }}" class="mt-6">
            @csrf
            <button class="bg-red-500 text-white px-4 py-2 rounded">Logout</button>
        </form>
    </div>

    <!-- Modal -->
    <div id="borrowModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center hidden">
        <div class="bg-white p-6 rounded shadow-lg w-full max-w-md">
            <h2 class="text-xl font-bold mb-4">Pinjam Buku: <span id="modalBookTitle"></span></h2>
            <form method="POST" action="{{ route('peminjaman.store') }}">
                @csrf
                <input type="hidden" name="book_id" id="modalBookId">
                <div class="mb-4">
                    <label for="return_date_planned" class="block text-sm font-medium text-gray-700">Tanggal Pengembalian (Rencana)</label>
                    <input type="date" name="return_date_planned" id="return_date_planned" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                </div>
                <div class="flex justify-end">
                    <button type="button" onclick="closeModal()" class="bg-gray-500 text-white px-4 py-2 rounded mr-2">Batal</button>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Pinjam</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(bookId, bookTitle) {
            document.getElementById('modalBookId').value = bookId;
            document.getElementById('modalBookTitle').innerText = bookTitle;
            document.getElementById('borrowModal').classList.remove('hidden');

            // Set min attribute for return_date_planned to today
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('return_date_planned').setAttribute('min', today);
        }

        function closeModal() {
            document.getElementById('borrowModal').classList.add('hidden');
            document.getElementById('modalBookId').value = '';
            document.getElementById('modalBookTitle').innerText = '';
            document.getElementById('return_date_planned').value = '';
        }
    </script>
</body>
</html>
