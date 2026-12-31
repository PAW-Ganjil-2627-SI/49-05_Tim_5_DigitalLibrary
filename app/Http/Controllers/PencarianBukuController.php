<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PencarianBukuController extends Controller
{
    public function index(Request $request)
    {
        $kataKunci = trim((string) $request->query('q', 'laskar pelangi'));
        if ($kataKunci === '') {
            $kataKunci = 'laskar pelangi';
        }

        $error = null;
        $jumlah = 0;
        $buku = [];

        try {
            $response = Http::timeout(10)->get('https://openlibrary.org/search.json', [
                'q' => $kataKunci,
                'fields' => 'key,title,author_name,first_publish_year,cover_i,cover_edition_key,edition_count',
                'limit' => 10,
            ]);

            if ($response->successful()) {
                $json = $response->json();
                $jumlah = $json['numFound'] ?? 0;   // data tunggal
                $buku = $json['docs'] ?? [];        // data berupa daftar
            } else {
                $error = 'Open Library membalas dengan status ' . $response->status() . '.';
            }
        } catch (ConnectionException $e) {
            $error = 'Tidak bisa terhubung ke Open Library. Cek koneksi internet.';
        }

        return view('cari-buku', compact('kataKunci', 'jumlah', 'buku', 'error'));
    }
}