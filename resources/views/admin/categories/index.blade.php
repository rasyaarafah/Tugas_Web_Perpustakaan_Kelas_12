<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Kategori</h2>
    </x-slot>

    @include('admin._menu')

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4 px-4">
            <form method="POST" action="{{ route('admin.categories.store') }}"
                  class="bg-white rounded-2xl shadow-sm p-5 flex gap-3">
                @csrf
                <input type="text" name="nama_kategori" value="{{ old('nama_kategori') }}"
                       placeholder="Nama kategori baru..." required
                       class="flex-1 rounded-xl border-gray-300">
                <button class="px-5 py-2 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                    Tambah
                </button>
            </form>
            @error('nama_kategori') <p class="text-sm text-red-500">{{ $message }}</p> @enderror

            <div class="bg-white rounded-2xl shadow-sm divide-y">
                @forelse ($categories as $c)
                    <div class="p-4 flex items-center justify-between">
                        <div>
                            <p class="font-semibold text-gray-800">{{ $c->nama_kategori }}</p>
                            <p class="text-xs text-gray-500">{{ $c->books_count }} buku</p>
                        </div>
                        <div class="flex items-center gap-4 text-sm">
                            <a href="{{ route('admin.categories.edit', $c) }}" class="text-indigo-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $c) }}"
                                  onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:underline">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="p-6 text-center text-gray-500">Belum ada kategori.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>