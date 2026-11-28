<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $book->judul }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-sm overflow-hidden md:flex">
                @if ($book->cover)
                    <img src="{{ asset('storage/'.$book->cover) }}" alt="{{ $book->judul }}"
                         class="md:w-64 h-64 md:h-auto object-cover">
                @else
                    <div class="md:w-64 h-64 flex items-center justify-center text-8xl font-bold text-white
                                bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500">
                        {{ strtoupper(substr($book->judul, 0, 1)) }}
                    </div>
                @endif

                <div class="p-6 flex-1">
                    <span class="text-xs font-semibold text-indigo-600">{{ $book->category->nama_kategori }}</span>
                    <h1 class="text-2xl font-bold text-gray-800 mt-1">{{ $book->judul }}</h1>
                    <p class="text-gray-500">oleh {{ $book->penulis }}</p>

                    <dl class="mt-4 text-sm text-gray-600 space-y-1">
                        <div><dt class="inline font-semibold">Penerbit:</dt> {{ $book->penerbit }}</div>
                        <div><dt class="inline font-semibold">Tahun:</dt> {{ $book->tahun_terbit }}</div>
                        <div><dt class="inline font-semibold">Stok:</dt> {{ $book->stok }}</div>
                    </dl>

                    <p class="mt-4 text-gray-700">{{ $book->deskripsi }}</p>

                    <div class="mt-6 flex gap-3">
                        <a href="{{ route('books.index') }}"
                           class="px-4 py-2 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-50">
                            ← Kembali
                        </a>
                        @if ($book->isAvailable())
                        <form method="POST" action="{{ route('cart.add', $book) }}">
                             @csrf
                              <button class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                                + Tambah ke Keranjang
                                </button>
                            </form>
                        @else
                           <span class="px-4 py-2 rounded-xl bg-gray-200 text-gray-500">Stok habis</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>