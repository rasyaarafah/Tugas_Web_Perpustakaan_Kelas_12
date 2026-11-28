<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">🛒 Keranjang Peminjaman</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if ($books->isEmpty())
                <div class="bg-white rounded-2xl shadow-sm p-10 text-center text-gray-500">
                    Keranjang masih kosong.
                    <div class="mt-4">
                        <a href="{{ route('books.index') }}" class="text-indigo-600 font-semibold">Cari buku →</a>
                    </div>
                </div>
            @else
                <div class="bg-white rounded-2xl shadow-sm divide-y">
                    @foreach ($books as $book)
                        <div class="p-4 flex items-center justify-between gap-4">
                            <div>
                                <p class="font-bold text-gray-800">{{ $book->judul }}</p>
                                <p class="text-sm text-gray-500">{{ $book->penulis }} · {{ $book->category->nama_kategori }}</p>
                            </div>
                            <form method="POST" action="{{ route('cart.remove', $book) }}">
                                @csrf @method('DELETE')
                                <button class="text-sm text-red-500 hover:underline">Hapus</button>
                            </form>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6 bg-indigo-50 rounded-2xl p-5 text-sm text-gray-700">
                    <p>Jumlah buku: <strong>{{ $books->count() }}</strong> (maks. {{ \App\Http\Controllers\CartController::MAX_BOOKS }})</p>
                    <p>Tanggal pinjam: <strong>{{ now()->translatedFormat('d F Y') }}</strong></p>
                    <p>Batas pengembalian:
                        <strong>{{ now()->addDays(\App\Http\Controllers\LoanController::LOAN_DAYS)->translatedFormat('d F Y') }}</strong>
                        ({{ \App\Http\Controllers\LoanController::LOAN_DAYS }} hari)
                    </p>
                </div>

                <form method="POST" action="{{ route('loans.store') }}" class="mt-6 flex gap-3">
                    @csrf
                    <a href="{{ route('books.index') }}"
                       class="px-4 py-2 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-50">
                        ← Tambah buku lain
                    </a>
                    <button class="px-6 py-2 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                        Konfirmasi Peminjaman
                    </button>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>