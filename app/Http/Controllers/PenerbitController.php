<?php

namespace App\Http\Controllers;

use App\Models\Penerbit;
use Illuminate\Http\Request;

class PenerbitController extends Controller
{
    public function index()
    {
        $penerbit = Penerbit::orderBy('id_penerbit', 'desc')->get();
        return view('penerbit.index', compact('penerbit'));
    }

    public function create()
    {
        return view('penerbit.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_penerbit' => ['required', 'string', 'max:255'],
            'wilayah_asal'  => ['required', 'string', 'max:255'],
            'nama_sales'    => ['required', 'string', 'max:255'],
            'telepon_sales' => ['required', 'string', 'max:50'],
            'email_sales'   => ['required', 'email', 'max:255'],
            'alamat'        => ['required', 'string'],
        ]);

        Penerbit::create($validated);

        return redirect()->route('penerbit.index')
            ->with('success', 'Data penerbit berhasil ditambahkan.');
    }

    public function edit(Penerbit $penerbit)
    {
        return view('penerbit.edit', compact('penerbit'));
    }

    public function update(Request $request, Penerbit $penerbit)
    {
        $validated = $request->validate([
            'nama_penerbit' => ['required', 'string', 'max:255'],
            'wilayah_asal'  => ['required', 'string', 'max:255'],
            'nama_sales'    => ['required', 'string', 'max:255'],
            'telepon_sales' => ['required', 'string', 'max:50'],
            'email_sales'   => ['required', 'email', 'max:255'],
            'alamat'        => ['required', 'string'],
        ]);

        $penerbit->update($validated);

        return redirect()->route('penerbit.index')
            ->with('success', 'Data penerbit berhasil diperbarui.');
    }

    public function destroy(Penerbit $penerbit)
    {
        $penerbit->delete();

        return redirect()->route('penerbit.index')
            ->with('success', 'Data penerbit berhasil dihapus.');
    }
}