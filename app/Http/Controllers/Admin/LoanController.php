<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Services\FineService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $loans = Loan::with('user', 'details')
            ->when($request->q, function ($query, $q) {
                $query->where(function ($w) use ($q) {
                    $w->where('kode_pinjam', 'like', "%{$q}%")
                      ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%"));
                });
            })
            ->when($request->status === 'dipinjam', fn ($q) => $q->where('status_peminjaman', 'dipinjam'))
            ->when($request->status === 'selesai', fn ($q) => $q->where('status_peminjaman', 'selesai'))
            ->when($request->status === 'terlambat', fn ($q) => $q
                ->where('status_peminjaman', 'dipinjam')
                ->whereDate('tanggal_kembali_seharusnya', '<', Carbon::today()))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.loans.index', compact('loans'));
    }

    public function show(Loan $loan)
    {
        $loan->load('user', 'details.book', 'fines');

        return view('admin.loans.show', compact('loan'));
    }

    public function processReturn(Request $request, Loan $loan, FineService $fineService)
    {
        $request->validate([
            'kondisi'   => 'required|array',
            'kondisi.*' => 'required|in:baik,rusak,hilang',
        ]);

        DB::transaction(function () use ($request, $loan, $fineService) {
            // kunci baris loan supaya tidak diproses dua kali
            $loan = Loan::whereKey($loan->id)->lockForUpdate()->firstOrFail();
            abort_if($loan->status_peminjaman !== 'dipinjam', 422, 'Peminjaman ini sudah diselesaikan.');

            $loan->load('details.book');
            $today = Carbon::today();
            $damaged = 0;
            $lost = 0;

            foreach ($loan->details as $detail) {
                $kondisi = $request->input("kondisi.{$detail->id}");
                abort_unless(in_array($kondisi, ['baik', 'rusak', 'hilang'], true), 422, 'Kondisi semua buku wajib diisi.');

                $detail->update(['kondisi' => $kondisi]);

                if ($kondisi === 'baik') {
                    $detail->book->increment('stok', $detail->jumlah);
                } elseif ($kondisi === 'rusak') {
                    $damaged += $detail->jumlah;
                } else {
                    $lost += $detail->jumlah;
                }
            }

            $lateDays = $loan->lateDays($today);

            if ($lateDays > 0) {
                $loan->fines()->create([
                    'jenis_denda'  => 'telat',
                    'jumlah_denda' => $fineService->late($lateDays, $loan->details->sum('jumlah')),
                ]);
            }
            if ($damaged > 0) {
                $loan->fines()->create([
                    'jenis_denda'  => 'rusak',
                    'jumlah_denda' => $fineService->damaged($damaged),
                ]);
            }
            if ($lost > 0) {
                $loan->fines()->create([
                    'jenis_denda'  => 'hilang',
                    'jumlah_denda' => $fineService->lost($lost),
                ]);
            }

            $loan->update([
                'tanggal_kembali'   => $today,
                'status_peminjaman' => 'selesai',
            ]);
        });

        return redirect()->route('admin.loans.show', $loan)
            ->with('success', 'Pengembalian berhasil diproses.');
    }
}