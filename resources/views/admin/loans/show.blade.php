<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $loan->kode_pinjam }}</h2>
    </x-slot>

    @include('admin._menu')

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 px-4 space-y-5">

            <div class="bg-white rounded-2xl shadow-sm p-6 text-sm text-gray-700 space-y-1">
                <p><strong>Anggota:</strong> {{ $loan->user->name }} ({{ $loan->user->email }})</p>
                <p><strong>Tanggal pinjam:</strong> {{ $loan->tanggal_pinjam->translatedFormat('d F Y') }}</p>
                <p><strong>Batas kembali:</strong> {{ $loan->tanggal_kembali_seharusnya->translatedFormat('d F Y') }}</p>
                @if ($loan->tanggal_kembali)
                    <p><strong>Dikembalikan:</strong> {{ $loan->tanggal_kembali->translatedFormat('d F Y') }}</p>
                @endif
            </div>

            @if ($loan->status_peminjaman === 'dipinjam')
                @php $late = $loan->lateDays(); @endphp

                @if ($late > 0)
                    <div class="rounded-xl bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm">
                        Terlambat <strong>{{ $late }} hari</strong>. Denda keterlambatan:
                        Rp {{ number_format($late * $loan->details->sum('jumlah') * \App\Services\FineService::LATE_PER_DAY, 0, ',', '.') }}
                        (Rp {{ number_format(\App\Services\FineService::LATE_PER_DAY, 0, ',', '.') }}/buku/hari)
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.loans.return', $loan) }}"
                      onsubmit="return confirm('Proses pengembalian ini? Tindakan tidak bisa dibatalkan.')"
                      class="bg-white rounded-2xl shadow-sm p-6">
                    @csrf
                    <h3 class="font-semibold text-gray-800 mb-3">Cek kondisi buku</h3>

                    <div class="divide-y">
                        @foreach ($loan->details as $d)
                            <div class="py-3 flex items-center justify-between gap-4">
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $d->book->judul }}</p>
                                    <p class="text-xs text-gray-500">{{ $d->book->penulis }}</p>
                                </div>
                                <select name="kondisi[{{ $d->id }}]" class="rounded-xl border-gray-300 text-sm">
                                    <option value="baik">Baik</option>
                                    <option value="rusak">Rusak (Rp {{ number_format(\App\Services\FineService::DAMAGED, 0, ',', '.') }})</option>
                                    <option value="hilang">Hilang (Rp {{ number_format(\App\Services\FineService::LOST, 0, ',', '.') }})</option>
                                </select>
                            </div>
                        @endforeach
                    </div>
                    @error('kondisi.*') <p class="text-sm text-red-500 mt-2">{{ $message }}</p> @enderror

                    <p class="mt-4 text-xs text-gray-500">
                        Buku kondisi baik otomatis menambah stok. Buku rusak/hilang tidak menambah stok.
                    </p>

                    <button class="mt-4 px-6 py-2 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                        Proses Pengembalian
                    </button>
                </form>
            @else
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h3 class="font-semibold text-gray-800 mb-3">Buku</h3>
                    <ul class="divide-y text-sm">
                        @foreach ($loan->details as $d)
                            <li class="py-2 flex justify-between">
                                <span>{{ $d->book->judul }}</span>
                                <span class="font-semibold {{ $d->kondisi === 'baik' ? 'text-green-600' : 'text-red-500' }}">
                                    {{ ucfirst($d->kondisi) }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($loan->fines->isNotEmpty())
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h3 class="font-semibold text-gray-800 mb-3">Denda</h3>
                    <ul class="divide-y text-sm">
                        @foreach ($loan->fines as $f)
                            <li class="py-2 flex items-center justify-between gap-3">
                                <span>{{ ucfirst($f->jenis_denda) }}: Rp {{ number_format($f->jumlah_denda, 0, ',', '.') }}</span>
                                @if ($f->status_bayar === 'belum')
                                    <form method="POST" action="{{ route('admin.fines.pay', $f) }}">
                                        @csrf @method('PATCH')
                                        <button class="px-3 py-1 rounded-lg bg-emerald-600 text-white text-xs font-semibold">
                                            Tandai lunas
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs font-semibold text-green-600">Lunas</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <a href="{{ route('admin.loans.index') }}" class="inline-block text-indigo-600 font-semibold">← Daftar peminjaman</a>
        </div>
    </div>
</x-app-layout>