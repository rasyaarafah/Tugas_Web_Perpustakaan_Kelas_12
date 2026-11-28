<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with('category')
            ->when($request->q, fn ($q, $s) => $q->where('judul', 'like', "%{$s}%")
                                                 ->orWhere('penulis', 'like', "%{$s}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        return view('admin.books.form', [
            'book' => new Book(),
            'categories' => Category::orderBy('nama_kategori')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Book::create($data);

        return redirect()->route('admin.books.index')->with('success', 'Buku ditambahkan.');
    }

    public function edit(Book $book)
    {
        return view('admin.books.form', [
            'book' => $book,
            'categories' => Category::orderBy('nama_kategori')->get(),
        ]);
    }

    public function update(Request $request, Book $book)
    {
        $data = $this->validated($request);

        if ($request->hasFile('cover')) {
            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        } else {
            unset($data['cover']);
        }

        $book->update($data);

        return redirect()->route('admin.books.index')->with('success', 'Buku diperbarui.');
    }

    public function destroy(Book $book)
    {
        if ($book->loanDetails()->exists()) {
            return back()->with('error', 'Buku punya riwayat peminjaman, tidak bisa dihapus.');
        }

        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }
        $book->delete();

        return back()->with('success', 'Buku dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'judul'        => 'required|string|max:200',
            'penulis'      => 'required|string|max:150',
            'penerbit'     => 'required|string|max:150',
            'tahun_terbit' => 'required|integer|between:1900,'.date('Y'),
            'stok'         => 'required|integer|min:0',
            'cover'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'deskripsi'    => 'nullable|string',
        ]);
    }
}