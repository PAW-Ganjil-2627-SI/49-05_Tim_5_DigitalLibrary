<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class OpenLibraryController extends Controller
{
    public function index()
    {
        // Mengambil data buku dari API Open Library
        $response = Http::get(
            'https://openlibrary.org/search.json',
            [
                'q' => 'laskar pelangi',
                'limit' => 8
            ]
        );

        // Mengubah response API menjadi JSON
        $json = $response->json();

        // Mengambil daftar buku
        $books = $json['docs'] ?? [];

        // Mengambil jumlah buku
        $total = $json['numFound'] ?? 0;

        // Mengirim data ke halaman Blade
        return view('open-library', compact('books', 'total'));
    }
}