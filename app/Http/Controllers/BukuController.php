<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Pengarang;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BukuController extends Controller
{
    // Menampilkan daftar buku
    public function index(Request $request)
    {
        $query = Buku::with(['pengarang', 'kategori']);

        // Fitur pencarian
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%")
                    ->orWhereHas('pengarang', function ($p) use ($search) {
                        $p->where('nama_pengarang', 'like', "%{$search}%");
                    });
            });
        }

        // Filter kategori
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        $bukus = $query->latest()->paginate(10)->withQueryString();
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('buku.index', compact('bukus', 'kategoris'));
    }

    // Menampilkan form tambah buku
    public function create()
    {
        $pengarangs = Pengarang::orderBy('nama_pengarang')->get();
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('buku.create', compact('pengarangs', 'kategoris'));
    }

    // Menyimpan buku baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'isbn' => ['nullable', 'string', 'max:30', 'unique:bukus,isbn'],
            'tahun_terbit' => ['nullable', 'integer', 'min:1000', 'max:' . date('Y')],
            'pengarang_id' => ['required', 'exists:pengarangs,id'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'deskripsi' => ['nullable', 'string'],
            'cover' => ['nullable', 'string', 'max:255'],
        ]);

        Buku::create($validated);

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    // Menampilkan detail buku
    public function show(Buku $buku)
    {
        $buku->load(['pengarang', 'kategori']);

        return view('buku.show', compact('buku'));
    }

    // Menampilkan form edit buku
    public function edit(Buku $buku)
    {
        $pengarangs = Pengarang::orderBy('nama_pengarang')->get();
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('buku.edit', compact('buku', 'pengarangs', 'kategoris'));
    }

    // Memperbarui data buku
    public function update(Request $request, Buku $buku)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'isbn' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('bukus', 'isbn')->ignore($buku->id),
            ],
            'tahun_terbit' => ['nullable', 'integer', 'min:1000', 'max:' . date('Y')],
            'pengarang_id' => ['required', 'exists:pengarangs,id'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'deskripsi' => ['nullable', 'string'],
            'cover' => ['nullable', 'string', 'max:255'],
        ]);

        $buku->update($validated);

        return redirect()->route('buku.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    // Menghapus buku
    public function destroy(Buku $buku)
    {
        $buku->delete();

        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil dihapus.');
    }
}