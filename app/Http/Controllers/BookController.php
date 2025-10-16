<?php

namespace App\Http\Controllers;

use App\Models\Book; // Mengimpor model Book
use Illuminate\Http\Request;

class BookController extends Controller
{
    // Menampilkan semua buku
    public function index()
    {
        $books = Book::all(); // Mengambil semua data dari tabel books [cite: 536]
        return view('books.index', compact('books')); // Mengirim data ke view [cite: 537]
    }

    // Menampilkan form untuk membuat buku baru
    public function create()
    {
        return view('books.create'); // Membuka view books/create.blade.php [cite: 541, 569]
    }

    // Menyimpan buku baru ke database
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'title' => 'required', // Judul wajib diisi [cite: 546]
            'author' => 'required' // Penulis wajib diisi [cite: 547]
        ]);

        Book::create($request->all()); // Menyimpan data ke database [cite: 549]
        return redirect()->route('books.index')->with('success', 'Book added successfully.'); // Kembali ke halaman utama [cite: 550]
    }

    // Menampilkan form untuk mengedit buku
    public function edit(Book $book)    
    {
        // Mengirim data buku yang akan diedit ke view edit
        return view('books.edit', compact('book'));
    }

    // Memperbarui data buku di database
    public function update(Request $request, Book $book)
    {
        // Validasi input
        $request->validate([
            'title' => 'required',
            'author' => 'required',
        ]);

        // Update data buku di database
        $book->update($request->all());

        // Arahkan kembali ke halaman utama dengan pesan sukses
        return redirect()->route('books.index')->with('success', 'Book updated successfully.');
    }

    // Menghapus buku dari database
    public function destroy(Book $book)
    {
        // Hapus buku
        $book->delete();

        // Arahkan kembali ke halaman utama dengan pesan sukses
        return redirect()->route('books.index')->with('success', 'Book deleted successfully.');
    }
}