<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Dashboard - Perpustakaan Digital</title>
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

    <div class="min-h-screen flex flex-col pt-20 px-4">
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

        <!-- Welcome Message -->
        <div class="w-full max-w-3xl mx-auto text-center py-8 animate-fadeIn">
            <div class="flex justify-center mb-4">
                <i class="fas fa-user text-5xl text-indigo-700 animate-float"></i>
            </div>
            <h1 class="text-4xl font-extrabold text-indigo-700 mb-2 animate-fadeIn">Halo, {{ auth()->user()->name }}</h1>
            <p class="text-lg text-gray-600 animate-fadeIn">Selamat datang di Perpustakaan Digital</p>
        </div>

        <!-- Available Books -->
        <div class="w-full max-w-4xl mx-auto mb-12">
            <h2 class="text-lg font-semibold text-indigo-700 mb-4 flex items-center gap-2 animate-fadeIn">
                <i class="fas fa-book-reader text-indigo-700"></i> Buku Tersedia
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($books as $book)
                    <div class="bg-white p-8 rounded-xl shadow-xl card-hover animate-fadeIn flex flex-col" style="animation-delay: {{ $loop->index * 0.1 }}s;">
                        <div class="flex items-center gap-4 mb-2">
                            <i class="fas fa-book-open text-4xl text-indigo-600 animate-float"></i>
                            <div>
                                <h3 class="font-bold text-lg text-gray-700">{{ $book->title }}</h3>
                                <p class="text-gray-600">Penulis: <span class="font-medium">{{ $book->author ?? '-' }}</span></p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between mt-2">
                            <span class="text-sm text-gray-500"><i class="fas fa-layer-group"></i> Stok: {{ $book->stock }}</span>
                            @if ($book->stock > 0)
                                <button onclick="openModal({{ $book->id }}, '{{ $book->title }}')" class="bg-indigo-500 text-white px-4 py-2 rounded-lg font-semibold btn-hover" aria-label="Pinjam buku">Pinjam</button>
                            @else
                                <span class="text-red-500 text-sm font-semibold">Stok habis</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Loan History -->
        <div class="w-full max-w-4xl mx-auto mb-12">
            <h2 class="text-lg font-semibold text-indigo-700 mb-4 flex items-center gap-2 animate-fadeIn">
                <i class="fas fa-archive text-indigo-700"></i> Riwayat Peminjaman
            </h2>
            <div class="bg-white p-8 rounded-xl shadow-xl card-hover animate-fadeIn">
                <table class="w-full">
                    <thead class="bg-indigo-100">
                        <tr>
                            <th class="p-3 text-left text-gray-700">Judul Buku</th>
                            <th class="p-3 text-left text-gray-700">Tanggal Pinjam</th>
                            <th class="p-3 text-left text-gray-700">Tanggal Kembali (Rencana)</th>
                            <th class="p-3 text-left text-gray-700">Tanggal Kembali (Aktual)</th>
                            <th class="p-3 text-left text-gray-700">Denda</th>
                            <th class="p-3 text-left text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($peminjaman as $p)
                            <tr class="border-t">
                                <td class="p-3">{{ $p->book->title }}</td>
                                <td class="p-3">{{ $p->borrow_date }}</td>
                                <td class="p-3">{{ $p->return_date_planned }}</td>
                                <td class="p-3">
                                    @if ($p->return_date)
                                        {{ $p->return_date }}
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="p-3">Rp {{ number_format($p->fine, 2, ',', '.') }}</td>
                                <td class="p-3">
                                    @if (!$p->return_date)
                                        <form method="POST" action="{{ route('peminjaman.return', $p->id) }}">
                                            @csrf
                                            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-lg font-semibold btn-hover" aria-label="Kembalikan buku">Kembalikan</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-3 text-center text-gray-500">Belum ada riwayat peminjaman</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal -->
        <div id="borrowModal" class="fixed inset-0 bg-black bg-opacity-30 hidden flex items-center justify-center z-40" role="dialog" aria-modal="true" aria-labelledby="modalBookTitle">
            <div class="bg-white p-8 rounded-xl shadow-xl w-full max-w-md animate-fadeIn">
                <button onclick="closeModal()" class="absolute top-4 right-4 text-gray-400 hover:text-red-500 text-xl font-bold" aria-label="Tutup modal">&times;</button>
                <h2 class="text-lg font-semibold text-indigo-700 mb-4 flex items-center gap-2">
                    <i class="fas fa-book text-indigo-700"></i> Pinjam Buku: <span id="modalBookTitle"></span>
                </h2>
                <form method="POST" action="{{ route('peminjaman.store') }}">
                    @csrf
                    <input type="hidden" name="book_id" id="modalBookId">
                    <div class="mb-4">
                        <label for="return_date_planned" class="block text-sm font-medium text-gray-700">Tanggal Pengembalian (Rencana)</label>
                        <input type="date" name="return_date_planned" id="return_date_planned" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="closeModal()" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg font-semibold btn-hover" aria-label="Batal">Batal</button>
                        <button type="submit" class="bg-indigo-500 text-white px-4 py-2 rounded-lg font-semibold btn-hover" aria-label="Pinjam buku">Pinjam</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openModal(bookId, bookTitle) {
            document.getElementById('modalBookId').value = bookId;
            document.getElementById('modalBookTitle').innerText = bookTitle;
            document.getElementById('borrowModal').classList.remove('hidden');
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('return_date_planned').setAttribute('min', today);
            document.getElementById('return_date_planned').focus();
        }

        function closeModal() {
            document.getElementById('borrowModal').classList.add('hidden');
            document.getElementById('modalBookId').value = '';
            document.getElementById('modalBookTitle').innerText = '';
            document.getElementById('return_date_planned').value = '';
        }

        document.getElementById('borrowModal').addEventListener('click', (e) => {
            if (e.target === document.getElementById('borrowModal')) {
                closeModal();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeModal();
            }
        });
    </script>
</body>
</html>