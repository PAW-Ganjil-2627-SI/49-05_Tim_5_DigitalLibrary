<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CariBukuController extends Controller
{
    public function index(Request $request)
    {
        $kataKunci = $request->input('q', 'laskar pelangi');

        $response = Http::timeout(30)->get('https://openlibrary.org/search.json', [
            'q' => $kataKunci,
            'limit' => 10,
        ]);

        $json = $response->json();

        $total = $json['numFound'] ?? 0;
        $daftarBuku = $json['docs'] ?? [];

        return view('cari-buku', compact('kataKunci', 'total', 'daftarBuku'));
    }
}