<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Buku</h2>
    </x-slot>

    @include('admin._menu')

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 px-4">
            <div class="flex flex-col sm:flex-row gap-3 mb-5">
                <form method="GET" class="flex-1 flex gap-3">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul / penulis..."
                           class="flex-1 rounded-xl border-gray-300">
                    <button class="px-5 py-2 rounded-xl bg-gray-800 text-white">Cari</button>
                </form>
                <a href="{{ route('admin.books.create') }}"
                   class="px-5 py-2 rounded-xl bg-indigo-600 text-white font-semibold text-center hover:bg-indigo-700">
                    + Tambah Buku
                </a>
            </div>

            <div class="bg-white rounded-2xl shadow-sm overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-500">
                        <tr>
                            <th class="p-3">Cover</th>
                            <th class="p-3">Judul</th>
                            <th class="p-3">Kategori</th>
                            <th class="p-3">Stok</th>
                            <th class="p-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($books as $b)
                            <tr>
                                <td class="p-3">
                                    @if ($b->cover)
                                        <img src="{{ asset('storage/'.$b->cover) }}" class="h-12 w-9 object-cover rounded">
                                    @else
                                        <div class="h-12 w-9 rounded bg-gradient-to-br from-indigo-500 to-pink-500 text-white
                                                    flex items-center justify-center font-bold">
                                            {{ strtoupper(substr($b->judul, 0, 1)) }}
                                        </div>
                                    @endif
                                </td>
                                <td class="p-3">
                                    <p class="font-semibold text-gray-800">{{ $b->judul }}</p>
                                    <p class="text-xs text-gray-500">{{ $b->penulis }}</p>
                                </td>
                                <td class="p-3">{{ $b->category->nama_kategori }}</td>
                                <td class="p-3 {{ $b->stok == 0 ? 'text-red-500 font-semibold' : '' }}">{{ $b->stok }}</td>
                                <td class="p-3">
                                    <div class="flex items-center gap-4 justify-end">
                                        <a href="{{ route('admin.books.edit', $b) }}" class="text-indigo-600 hover:underline">Edit</a>
                                        <form method="POST" action="{{ route('admin.books.destroy', $b) }}"
                                              onsubmit="return confirm('Hapus buku ini?')">
                                            @csrf @method('DELETE')
                                            <button class="text-red-500 hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-8 text-center text-gray-500">Tidak ada buku.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-5">{{ $books->links() }}</div>
        </div>
    </div>
</x-app-layout>