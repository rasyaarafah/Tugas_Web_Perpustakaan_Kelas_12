<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Fine;
use App\Models\Loan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalBooks'   => Book::count(),
            'totalMembers' => User::where('role', 'anggota')->count(),
            'activeLoans'  => Loan::where('status_peminjaman', 'dipinjam')->count(),
            'unpaidFines'  => Fine::where('status_bayar', 'belum')->sum('jumlah_denda'),
        ]);
    }
}