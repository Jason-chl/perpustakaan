@php
    $isAdmin = auth()->check() && auth()->user()?->role === 'admin';
    $isMember = auth()->check() && auth()->user()?->role === 'member'; // Sesuaikan 'member' dengan role di DB
@endphp

@if(auth()->check()) {{-- Tampilkan navbar untuk user yang login --}}
    <nav class="bg-white/80 backdrop-blur sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <div class="flex items-center gap-3">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 group">
                        <svg class="w-6 h-6 text-indigo-700 group-hover:text-indigo-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253z" />
                        </svg>
                        <span class="font-extrabold text-indigo-700 group-hover:text-indigo-600 transition">Perpustakaan</span>
                        @if($isAdmin)
                            <span class="ml-2 text-xs font-semibold px-2 py-0.5 rounded-full bg-indigo-100 text-indigo-700">Admin</span>
                        @elseif($isMember)
                            <span class="ml-2 text-xs font-semibold px-2 py-0.5 rounded-full bg-green-100 text-green-700">Member</span>
                        @else
                            <span class="ml-2 text-xs font-semibold px-2 py-0.5 rounded-full bg-gray-100 text-gray-700">User</span>
                        @endif
                    </a>
                </div>

                <div class="flex items-center gap-6">
                    @if($isAdmin)
                        {{-- Navbar untuk Admin --}}
                        <a href="{{ route('dashboard') }}" class="text-sm font-medium {{ request()->routeIs('dashboard') ? 'text-indigo-600' : 'text-gray-600 hover:text-indigo-600' }} transition">Dashboard</a>
                        <a href="{{ route('members.index') }}" class="text-sm font-medium {{ request()->routeIs('members.*') ? 'text-indigo-600' : 'text-gray-600 hover:text-indigo-600' }} transition">Anggota</a>
                        <a href="{{ route('books.index') }}" class="text-sm font-medium {{ request()->routeIs('books.*') ? 'text-indigo-600' : 'text-gray-600 hover:text-indigo-600' }} transition">Buku</a>
                        <a href="{{ route('peminjaman.index') }}" class="text-sm font-medium {{ request()->routeIs('peminjaman.*') ? 'text-indigo-600' : 'text-gray-600 hover:text-indigo-600' }} transition">Peminjaman</a>
                    @elseif($isMember)
                        {{-- Navbar untuk Member --}}
                        <a href="{{ route('dashboard') }}" class="text-sm font-medium {{ request()->routeIs('dashboard') ? 'text-indigo-600' : 'text-gray-600 hover:text-indigo-600' }} transition">Dashboard</a>
                        <a href="{{ route('member.peminjaman') }}" class="text-sm font-medium {{ request()->routeIs('member.peminjaman') ? 'text-indigo-600' : 'text-gray-600 hover:text-indigo-600' }} transition">Riwayat Peminjaman</a>
                    @endif
                    <div class="flex items-center gap-3 pl-4 ml-2 border-l border-gray-200">
                        <span class="text-sm text-gray-600">{{ auth()->user()?->name ?? 'User' }}</span>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-sm font-semibold text-red-600 hover:text-white hover:bg-red-600 px-3 py-1.5 rounded-full transition">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>
@endif