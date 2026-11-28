<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">📚 Katalog Buku</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Search & filter --}}
            <form method="GET" action="{{ route('books.index') }}"
                  class="flex flex-col sm:flex-row gap-3 mb-6 px-4 sm:px-0">
                <input type="text" name="q" value="{{ request('q') }}"
                       placeholder="Cari judul atau penulis..."
                       class="flex-1 rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                <select name="category" class="rounded-xl border-gray-300">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>
                            {{ $cat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                <button class="px-6 py-2 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                    Cari
                </button>
            </form>

            {{-- Grid --}}
            @if ($books->isEmpty())
                <p class="text-center text-gray-500 py-16">Buku tidak ditemukan 😢</p>
            @else
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5 px-4 sm:px-0">
                    @foreach ($books as $book)
                        <a href="{{ route('books.show', $book) }}"
                           class="group bg-white rounded-2xl shadow-sm hover:shadow-lg transition overflow-hidden">
                            @if ($book->cover)
                                <img src="{{ asset('storage/'.$book->cover) }}" alt="{{ $book->judul }}"
                                     class="h-48 w-full object-cover">
                            @else
                                <div class="h-48 flex items-center justify-center text-6xl font-bold text-white
                                            bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500">
                                    {{ strtoupper(substr($book->judul, 0, 1)) }}
                                </div>
                            @endif

                            <div class="p-4">
                                <span class="text-xs font-semibold text-indigo-600">
                                    {{ $book->category->nama_kategori }}
                                </span>
                                <h3 class="font-bold text-gray-800 mt-1 line-clamp-2 group-hover:text-indigo-600">
                                    {{ $book->judul }}
                                </h3>
                                <p class="text-sm text-gray-500">{{ $book->penulis }}</p>

                                <p class="mt-3 text-xs font-semibold
                                          {{ $book->isAvailable() ? 'text-green-600' : 'text-red-500' }}">
                                    {{ $book->isAvailable() ? 'Tersedia: '.$book->stok : 'Habis' }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="mt-8 px-4 sm:px-0">{{ $books->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>