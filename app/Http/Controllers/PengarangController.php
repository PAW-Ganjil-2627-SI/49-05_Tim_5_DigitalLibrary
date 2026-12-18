<?php

namespace App\Http\Controllers;

use App\Models\Pengarang;
use Illuminate\Http\Request;

class PengarangController extends Controller
{
    // Menampilkan daftar pengarang
    public function index()
    {
        $pengarangs = Pengarang::withCount('bukus')
            ->orderBy('nama_pengarang')
            ->paginate(10);

        return view('pengarang.index', compact('pengarangs'));
    }

    // Menampilkan form tambah pengarang
    public function create()
    {
        return view('pengarang.create');
    }

    // Menyimpan pengarang baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pengarang' => ['required', 'string', 'max:100'],
        ]);

        Pengarang::create($validated);

        return redirect()->route('pengarang.index')
            ->with('success', 'Pengarang berhasil ditambahkan.');
    }

    // Menampilkan detail pengarang
    public function show(Pengarang $pengarang)
    {
        $pengarang->load('bukus');

        return view('pengarang.show', compact('pengarang'));
    }

    // Menampilkan form edit pengarang
    public function edit(Pengarang $pengarang)
    {
        return view('pengarang.edit', compact('pengarang'));
    }

    // Memperbarui data pengarang
    public function update(Request $request, Pengarang $pengarang)
    {
        $validated = $request->validate([
            'nama_pengarang' => ['required', 'string', 'max:100'],
        ]);

        $pengarang->update($validated);

        return redirect()->route('pengarang.index')
            ->with('success', 'Data pengarang berhasil diperbarui.');
    }

    // Menghapus pengarang
    public function destroy(Pengarang $pengarang)
    {
        if ($pengarang->bukus()->exists()) {
            return redirect()->route('pengarang.index')
                ->with('error', 'Pengarang tidak dapat dihapus karena masih memiliki buku.');
        }

        $pengarang->delete();

        return redirect()->route('pengarang.index')
            ->with('success', 'Pengarang berhasil dihapus.');
    }
}