<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LoanController extends Controller
{
    public const LOAN_DAYS = 7;

    public function index(Request $request)
    {
        $loans = Loan::with('details.book')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('loans.index', compact('loans'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $ids = session('cart', []);

        if (!$user->is_active) {
            return back()->with('error', 'Akun Anda tidak aktif. Hubungi admin.');
        }
        if (empty($ids)) {
            return back()->with('error', 'Keranjang masih kosong.');
        }

        try {
            $loan = DB::transaction(function () use ($user, $ids) {
                $books = Book::whereIn('id', $ids)->lockForUpdate()->get();

                if ($books->count() !== count($ids)) {
                    throw new \RuntimeException('Ada buku di keranjang yang sudah tidak tersedia.');
                }
                foreach ($books as $book) {
                    if ($book->stok < 1) {
                        throw new \RuntimeException('Stok "'.$book->judul.'" baru saja habis.');
                    }
                }

                $today = Carbon::today();

                $loan = Loan::create([
                    'kode_pinjam' => 'PJM-'.$today->format('Ymd').'-'.strtoupper(Str::random(4)),
                    'user_id' => $user->id,
                    'tanggal_pinjam' => $today,
                    'tanggal_kembali_seharusnya' => $today->copy()->addDays(self::LOAN_DAYS),
                    'status_peminjaman' => 'dipinjam',
                ]);

                foreach ($books as $book) {
                    $loan->details()->create(['book_id' => $book->id, 'jumlah' => 1]);
                    $book->decrement('stok');
                }

                return $loan;
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        session()->forget('cart');

        return redirect()->route('loans.show', $loan)->with('success', 'Peminjaman berhasil! 🎉');
    }

    public function show(Loan $loan)
    {
        abort_if($loan->user_id !== auth()->id(), 403);

        $loan->load('details.book', 'fines');

        return view('loans.show', compact('loan'));
    }
}