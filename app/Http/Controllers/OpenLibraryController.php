<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class OpenLibraryController extends Controller
{
    public function index()
    {
        $response = Http::timeout(30)->get(
            'https://openlibrary.org/search.json',
            [
                'q' => 'laskar pelangi',
                'limit' => 8,
            ]
        );

        if ($response->failed()) {
            return view('open-library', [
                'books' => [],
                'total' => 0,
            ]);
        }

        $json = $response->json();

        $books = $json['docs'] ?? [];
        $total = $json['numFound'] ?? 0;

        return view('open-library', compact('books', 'total'));
    }
}