<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Peminjaman & Pengembalian</h2>
    </x-slot>

    @include('admin._menu')

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 px-4">
            <form method="GET" class="flex flex-col sm:flex-row gap-3 mb-5">
                <input type="text" name="q" value="{{ request('q') }}"
                       placeholder="Cari kode pinjam / nama anggota..."
                       class="flex-1 rounded-xl border-gray-300">
                <select name="status" class="rounded-xl border-gray-300">
                    <option value="">Semua status</option>
                    <option value="dipinjam" @selected(request('status') === 'dipinjam')>Sedang dipinjam</option>
                    <option value="terlambat" @selected(request('status') === 'terlambat')>Terlambat</option>
                    <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
                </select>
                <button class="px-5 py-2 rounded-xl bg-gray-800 text-white">Filter</button>
            </form>

            <div class="bg-white rounded-2xl shadow-sm overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-500">
                        <tr>
                            <th class="p-3">Kode</th>
                            <th class="p-3">Anggota</th>
                            <th class="p-3">Pinjam</th>
                            <th class="p-3">Batas kembali</th>
                            <th class="p-3">Buku</th>
                            <th class="p-3">Status</th>
                            <th class="p-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($loans as $loan)
                            <tr>
                                <td class="p-3 font-semibold text-indigo-600">{{ $loan->kode_pinjam }}</td>
                                <td class="p-3">{{ $loan->user->name }}</td>
                                <td class="p-3">{{ $loan->tanggal_pinjam->format('d/m/Y') }}</td>
                                <td class="p-3">{{ $loan->tanggal_kembali_seharusnya->format('d/m/Y') }}</td>
                                <td class="p-3">{{ $loan->details->sum('jumlah') }}</td>
                                <td class="p-3">
                                    @if ($loan->status_peminjaman === 'selesai')
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Selesai</span>
                                    @elseif ($loan->isOverdue())
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                            Terlambat {{ $loan->lateDays() }} hari
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">Dipinjam</span>
                                    @endif
                                </td>
                                <td class="p-3 text-right">
                                    <a href="{{ route('admin.loans.show', $loan) }}" class="text-indigo-600 hover:underline">
                                        {{ $loan->status_peminjaman === 'dipinjam' ? 'Proses' : 'Detail' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="p-8 text-center text-gray-500">Tidak ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-5">{{ $loans->links() }}</div>
        </div>
    </div>
</x-app-layout>