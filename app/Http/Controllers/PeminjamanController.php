<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Peminjaman;
use App\Models\Member;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'return_date_planned' => 'required|date|after_or_equal:today',
        ]);

        $book = Book::findOrFail($request->book_id);

        // Cek apakah stok tersedia
        if ($book->stock <= 0) {
            return redirect()->back()->with('error', 'Buku tidak tersedia untuk dipinjam.');
        }

        // Cek apakah member sudah meminjam buku ini dan belum mengembalikan
        $existingPeminjaman = Peminjaman::where('member_id', Auth::id())
            ->where('book_id', $request->book_id)
            ->whereNull('return_date')
            ->exists();

        if ($existingPeminjaman) {
            return redirect()->back()->with('error', 'Anda sudah meminjam buku ini.');
        }

        // Kurangi stok buku
        $book->decrement('stock');

        // Buat record peminjaman
        Peminjaman::create([
            'book_id' => $request->book_id,
            'member_id' => Auth::id(),
            'borrow_date' => Carbon::today()->toDateString(),
            'return_date_planned' => $request->return_date_planned,
            'fine' => 0.00,
        ]);

        return redirect()->back()->with('success', 'Buku berhasil dipinjam!');
    }

    public function returnBook($id)
    {
        $peminjaman = Peminjaman::where('member_id', Auth::id())->findOrFail($id);

        // Cek apakah buku sudah dikembalikan
        if ($peminjaman->return_date) {
            return redirect()->back()->with('error', 'Buku sudah dikembalikan.');
        }

        // Hitung denda jika terlambat
        $returnDatePlanned = Carbon::parse($peminjaman->return_date_planned);
        $returnDateActual = Carbon::today();
        $fine = 0.00;

        if ($returnDateActual->gt($returnDatePlanned)) {
            $daysLate = $returnDateActual->diffInDays($returnDatePlanned);
            $fine = $daysLate * 1000; // Rp 1.000 per hari keterlambatan
        }

        // Tambah stok buku kembali
        $book = Book::findOrFail($peminjaman->book_id);
        $book->increment('stock');

        // Update tanggal pengembalian dan denda
        $peminjaman->update([
            'return_date' => $returnDateActual->toDateString(),
            'fine' => $fine,
        ]);

        return redirect()->back()->with('success', 'Buku berhasil dikembalikan!' . ($fine > 0 ? ' Denda: Rp ' . number_format($fine, 2, ',', '.') : ''));
    }
}
