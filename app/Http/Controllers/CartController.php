<?php

namespace App\Http\Controllers;

use App\Models\Book;

class CartController extends Controller
{
    public const MAX_BOOKS = 5;

    public function index()
    {
        $books = Book::with('category')->whereIn('id', session('cart', []))->get();

        return view('cart.index', compact('books'));
    }

    public function add(Book $book)
    {
        $cart = session('cart', []);

        if (!$book->isAvailable()) {
            return back()->with('error', 'Maaf, stok buku ini habis.');
        }
        if (in_array($book->id, $cart)) {
            return back()->with('error', 'Buku ini sudah ada di keranjang.');
        }
        if (count($cart) >= self::MAX_BOOKS) {
            return back()->with('error', 'Maksimal '.self::MAX_BOOKS.' buku per peminjaman.');
        }

        $cart[] = $book->id;
        session(['cart' => $cart]);

        return back()->with('success', '"'.$book->judul.'" masuk keranjang.');
    }

    public function remove(Book $book)
    {
        session(['cart' => array_values(array_diff(session('cart', []), [$book->id]))]);

        return back()->with('success', 'Buku dihapus dari keranjang.');
    }
}