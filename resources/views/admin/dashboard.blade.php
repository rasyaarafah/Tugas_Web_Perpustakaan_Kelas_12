<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">🛠️ Panel Admin</h2>
    </x-slot>

    @include('admin._menu')

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-2 lg:grid-cols-4 gap-5 px-4">
            @foreach ([
                ['Total Buku', $totalBooks, 'from-indigo-500 to-purple-500'],
                ['Anggota', $totalMembers, 'from-pink-500 to-rose-500'],
                ['Sedang Dipinjam', $activeLoans, 'from-amber-500 to-orange-500'],
                ['Denda Belum Lunas', 'Rp '.number_format($unpaidFines, 0, ',', '.'), 'from-emerald-500 to-teal-500'],
            ] as [$label, $value, $gradient])
                <div class="rounded-2xl p-5 text-white bg-gradient-to-br {{ $gradient }} shadow-sm">
                    <p class="text-sm opacity-90">{{ $label }}</p>
                    <p class="text-2xl font-bold mt-1">{{ $value }}</p>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>