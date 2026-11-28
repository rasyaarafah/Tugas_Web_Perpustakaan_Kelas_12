<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Bukti Peminjaman</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <p class="text-xs uppercase tracking-wide text-gray-400">Kode peminjaman</p>
                <p class="text-2xl font-bold text-indigo-600">{{ $loan->kode_pinjam }}</p>

                <dl class="mt-4 text-sm text-gray-700 space-y-1">
                    <div><dt class="inline font-semibold">Tanggal pinjam:</dt> {{ $loan->tanggal_pinjam->translatedFormat('d F Y') }}</div>
                    <div><dt class="inline font-semibold">Batas kembali:</dt> {{ $loan->tanggal_kembali_seharusnya->translatedFormat('d F Y') }}</div>
                    <div><dt class="inline font-semibold">Status:</dt> {{ ucfirst($loan->status_peminjaman) }}</div>
                </dl>

                <h3 class="mt-6 font-semibold text-gray-800">Buku yang dipinjam</h3>
                <ul class="mt-2 divide-y">
                    @foreach ($loan->details as $d)
                        <li class="py-2 text-sm">
                            {{ $d->book->judul }} <span class="text-gray-400">— {{ $d->book->penulis }}</span>
                        </li>
                    @endforeach
                </ul>

                @if ($loan->fines->isNotEmpty())
                    <h3 class="mt-6 font-semibold text-gray-800">Denda</h3>
                    <ul class="mt-2 text-sm">
                        @foreach ($loan->fines as $f)
                            <li>{{ ucfirst($f->jenis_denda) }}: Rp {{ number_format($f->jumlah_denda, 0, ',', '.') }}
                                ({{ $f->status_bayar }})</li>
                        @endforeach
                    </ul>
                @endif

                <p class="mt-6 text-xs text-gray-400">Tunjukkan kode ini ke petugas saat mengembalikan buku.</p>
            </div>

            <a href="{{ route('loans.index') }}" class="inline-block mt-4 text-indigo-600 font-semibold">← Riwayat</a>
        </div>
    </div>
</x-app-layout>