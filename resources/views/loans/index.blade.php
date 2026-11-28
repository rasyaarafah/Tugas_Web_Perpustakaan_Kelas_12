<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">📖 Riwayat Peminjaman</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @forelse ($loans as $loan)
                <a href="{{ route('loans.show', $loan) }}"
                   class="block bg-white rounded-2xl shadow-sm hover:shadow-md transition p-5">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-bold text-gray-800">{{ $loan->kode_pinjam }}</p>
                            <p class="text-sm text-gray-500">
                                {{ $loan->tanggal_pinjam->format('d/m/Y') }} →
                                {{ $loan->tanggal_kembali_seharusnya->format('d/m/Y') }}
                            </p>
                        </div>
                        <span class="text-xs font-semibold px-3 py-1 rounded-full
                            {{ $loan->status_peminjaman === 'selesai' ? 'bg-green-100 text-green-700'
                               : ($loan->isOverdue() ? 'bg-red-100 text-red-700'
                               : 'bg-yellow-100 text-yellow-700') }}">
                            {{ $loan->status_peminjaman === 'selesai' ? 'Selesai'
                               : ($loan->isOverdue() ? 'Terlambat' : 'Dipinjam') }}
                        </span>
                    </div>
                    <p class="mt-3 text-sm text-gray-600">
                        {{ $loan->details->map(fn ($d) => $d->book->judul)->join(', ') }}
                    </p>
                </a>
            @empty
                <p class="text-center text-gray-500 py-16">Belum ada peminjaman.</p>
            @endforelse

            {{ $loans->links() }}
        </div>
    </div>
</x-app-layout>