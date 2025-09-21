<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Book;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MemberController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:members,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:member,admin',
        ]);

        Member::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('members.index')->with('success', 'Anggota berhasil ditambahkan!');
    }

    public function dashboard()
    {
        $member = auth()->user();
        $books = Book::where('stock', '>', 0)->get();
        return view('dashboard.member', compact('books', 'member'));
    }

    public function history()
    {
        $userId = auth()->id();
        $peminjaman = Peminjaman::with('book')->where('member_id', $userId)->get();
        return view('member.history', compact('peminjaman'));
    }
}