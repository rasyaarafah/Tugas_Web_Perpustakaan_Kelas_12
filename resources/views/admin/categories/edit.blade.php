<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Kategori</h2>
    </x-slot>

    @include('admin._menu')

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8 px-4">
            <form method="POST" action="{{ route('admin.categories.update', $category) }}"
                  class="bg-white rounded-2xl shadow-sm p-6 space-y-4">
                @csrf @method('PUT')
                <input type="text" name="nama_kategori" value="{{ old('nama_kategori', $category->nama_kategori) }}"
                       required class="w-full rounded-xl border-gray-300">
                @error('nama_kategori') <p class="text-sm text-red-500">{{ $message }}</p> @enderror
                <div class="flex gap-3">
                    <a href="{{ route('admin.categories.index') }}"
                       class="px-4 py-2 rounded-xl border border-gray-300 text-gray-700">Batal</a>
                    <button class="px-5 py-2 rounded-xl bg-indigo-600 text-white font-semibold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>