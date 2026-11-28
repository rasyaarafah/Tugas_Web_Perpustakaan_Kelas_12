<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $book->exists ? 'Edit Buku' : 'Tambah Buku' }}
        </h2>
    </x-slot>

    @include('admin._menu')

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 px-4">
            <form method="POST" enctype="multipart/form-data"
                  action="{{ $book->exists ? route('admin.books.update', $book) : route('admin.books.store') }}"
                  class="bg-white rounded-2xl shadow-sm p-6 space-y-4">
                @csrf
                @if ($book->exists) @method('PUT') @endif

                @php
                    $fields = [
                        ['judul', 'Judul', 'text'],
                        ['penulis', 'Penulis', 'text'],
                        ['penerbit', 'Penerbit', 'text'],
                        ['tahun_terbit', 'Tahun terbit', 'number'],
                        ['stok', 'Stok', 'number'],
                    ];
                @endphp

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori</label>
                    <select name="category_id" required class="w-full rounded-xl border-gray-300">
                        <option value="">Pilih kategori...</option>
                        @foreach ($categories as $c)
                            <option value="{{ $c->id }}" @selected(old('category_id', $book->category_id) == $c->id)>
                                {{ $c->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                @foreach ($fields as [$name, $label, $type])
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">{{ $label }}</label>
                        <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $book->$name) }}"
                               required class="w-full rounded-xl border-gray-300">
                        @error($name) <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                @endforeach

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="deskripsi" rows="4" class="w-full rounded-xl border-gray-300">{{ old('deskripsi', $book->deskripsi) }}</textarea>
                    @error('deskripsi') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Cover (jpg/png/webp, maks 2 MB)</label>
                    @if ($book->cover)
                        <img src="{{ asset('storage/'.$book->cover) }}" class="h-28 rounded-lg mb-2">
                    @endif
                    <input type="file" name="cover" accept="image/*" class="w-full text-sm">
                    @error('cover') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-3 pt-2">
                    <a href="{{ route('admin.books.index') }}"
                       class="px-4 py-2 rounded-xl border border-gray-300 text-gray-700">Batal</a>
                    <button class="px-5 py-2 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>