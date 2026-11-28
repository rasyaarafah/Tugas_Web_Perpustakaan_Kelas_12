<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Anggota</h2>
    </x-slot>

    @include('admin._menu')

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 px-4">
            <form method="GET" class="flex gap-3 mb-5">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / email..."
                       class="flex-1 rounded-xl border-gray-300">
                <button class="px-5 py-2 rounded-xl bg-gray-800 text-white">Cari</button>
            </form>

            <div class="bg-white rounded-2xl shadow-sm overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-500">
                        <tr>
                            <th class="p-3">Nama</th>
                            <th class="p-3">Kontak</th>
                            <th class="p-3">Total pinjam</th>
                            <th class="p-3">Sedang dipinjam</th>
                            <th class="p-3">Status</th>
                            <th class="p-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($members as $m)
                            <tr>
                                <td class="p-3">
                                    <p class="font-semibold text-gray-800">{{ $m->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $m->email }}</p>
                                </td>
                                <td class="p-3">{{ $m->no_hp ?? '-' }}</td>
                                <td class="p-3">{{ $m->loans_count }}</td>
                                <td class="p-3">{{ $m->active_loans_count }}</td>
                                <td class="p-3">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        {{ $m->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }}">
                                        {{ $m->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="p-3 text-right">
                                    <form method="POST" action="{{ route('admin.members.toggle', $m) }}">
                                        @csrf @method('PATCH')
                                        <button class="{{ $m->is_active ? 'text-red-500' : 'text-emerald-600' }} font-semibold hover:underline">
                                            {{ $m->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-8 text-center text-gray-500">Belum ada anggota.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-5">{{ $members->links() }}</div>
        </div>
    </div>
</x-app-layout>