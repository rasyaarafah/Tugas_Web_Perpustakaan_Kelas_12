<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fine;
use Illuminate\Http\Request;

class FineController extends Controller
{
    public function index(Request $request)
    {
        $fines = Fine::with('loan.user')
            ->when($request->status, fn ($q, $s) => $q->where('status_bayar', $s))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalUnpaid = Fine::where('status_bayar', 'belum')->sum('jumlah_denda');

        return view('admin.fines.index', compact('fines', 'totalUnpaid'));
    }

    public function pay(Fine $fine)
    {
        $fine->update(['status_bayar' => 'lunas']);

        return back()->with('success', 'Denda ditandai lunas.');
    }
}