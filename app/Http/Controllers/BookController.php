<?php

namespace App\Http\Controllers;

use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    private const KATEGORI = ['Fiksi', 'Nonfiksi', 'Teknologi', 'Sejarah', 'Sains', 'Referensi'];

    public function index()
    {
        $books = Book::orderBy('id')->get();

        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.create', ['categories' => $this->kategoriUntukPengguna()]);
    }

    public function store(Request $request)
    {
        $data = $this->validateBook($request);

        Book::create($data);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Book $book)
    {
        return view('books.edit', ['book' => $book, 'categories' => $this->kategoriUntukPengguna()]);
    }

    public function update(Request $request, Book $book)
    {
        $data = $this->validateBook($request);

        $book->update($data);

        return redirect()->route('books.index')->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus.');
    }

    // Kategori Referensi hanya boleh dipilih admin
    private function kategoriUntukPengguna(): array
    {
        if (auth()->user()->hasRole('admin')) {
            return self::KATEGORI;
        }

        return array_values(array_diff(self::KATEGORI, ['Referensi']));
    }

    private function validateBook(Request $request): array
    {
        return $request->validate([
            'judul'        => ['required', 'string', 'max:255'],
            'isbn'         => ['required', 'string', 'max:30'],
            'tahun_terbit' => ['required', 'integer', 'between:1901,2155'],
            'pengarang'    => ['required', 'string', 'max:150'],
            'kategori'     => ['required', Rule::in($this->kategoriUntukPengguna())],
        ], [
            'required' => 'Kolom :attribute wajib diisi.',
            'max'      => 'Kolom :attribute terlalu panjang.',
            'integer'  => 'Tahun terbit harus berupa angka.',
            'between'  => 'Tahun terbit harus antara 1901 dan 2155.',
            'in'       => 'Kategori tidak valid.',
        ]);
    }
}
