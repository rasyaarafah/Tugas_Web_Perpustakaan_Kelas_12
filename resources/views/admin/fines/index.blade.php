<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Denda</h2>
    </x-slot>

    @include('admin._menu')

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 px-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                <p class="text-sm text-gray-600">
                    Total belum lunas:
                    <strong class="text-red-600">Rp {{ number_format($totalUnpaid, 0, ',', '.') }}</strong>
                </p>
                <form method="GET">
                    <select name="status" onchange="this.form.submit()" class="rounded-xl border-gray-300 text-sm">
                        <option value="">Semua</option>
                        <option value="belum" @selected(request('status') === 'belum')>Belum lunas</option>
                        <option value="lunas" @selected(request('status') === 'lunas')>Lunas</option>
                    </select>
                </form>
            </div>

            <div class="bg-white rounded-2xl shadow-sm overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-500">
                        <tr>
                            <th class="p-3">Peminjaman</th>
                            <th class="p-3">Anggota</th>
                            <th class="p-3">Jenis</th>
                            <th class="p-3">Jumlah</th>
                            <th class="p-3">Status</th>
                            <th class="p-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($fines as $f)
                            <tr>
                                <td class="p-3">
                                    <a href="{{ route('admin.loans.show', $f->loan) }}" class="text-indigo-600 hover:underline">
                                        {{ $f->loan->kode_pinjam }}
                                    </a>
                                </td>
                                <td class="p-3">{{ $f->loan->user->name }}</td>
                                <td class="p-3">{{ ucfirst($f->jenis_denda) }}</td>
                                <td class="p-3">Rp {{ number_format($f->jumlah_denda, 0, ',', '.') }}</td>
                                <td class="p-3">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        {{ $f->status_bayar === 'lunas' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $f->status_bayar === 'lunas' ? 'Lunas' : 'Belum lunas' }}
                                    </span>
                                </td>
                                <td class="p-3 text-right">
                                    @if ($f->status_bayar === 'belum')
                                        <form method="POST" action="{{ route('admin.fines.pay', $f) }}">
                                            @csrf @method('PATCH')
                                            <button class="text-emerald-600 font-semibold hover:underline">Tandai lunas</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-8 text-center text-gray-500">Belum ada denda.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-5">{{ $fines->links() }}</div>
        </div>
    </div>
</x-app-layout>