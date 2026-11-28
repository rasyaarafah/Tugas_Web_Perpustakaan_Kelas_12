<div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-6 flex flex-wrap gap-2 px-4 text-sm font-semibold">
    @foreach ([
        ['admin.dashboard', 'Dashboard', 'admin.dashboard'],
        ['admin.loans.index', 'Peminjaman', 'admin.loans.*'],
        ['admin.fines.index', 'Denda', 'admin.fines.*'],
        ['admin.books.index', 'Buku', 'admin.books.*'],
        ['admin.categories.index', 'Kategori', 'admin.categories.*'],
        ['admin.members.index', 'Anggota', 'admin.members.*'],
    ] as [$route, $label, $pattern])
        <a href="{{ route($route) }}"
           class="px-4 py-2 rounded-xl {{ request()->routeIs($pattern) ? 'bg-indigo-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-100' }}">
            {{ $label }}
        </a>
    @endforeach
</div>