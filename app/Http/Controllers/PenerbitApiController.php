<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PenerbitApiController extends Controller
{
    public function index(Request $request)
    {
        $nama = $request->query('nama');   // nama penerbit dari database (boleh kosong)

        // kalau ada nama penerbit, cari berdasarkan penerbit; kalau tidak, pakai kata kunci awal
        $pencarian = $nama
            ? ['publisher' => $nama]
            : ['q' => 'laskar pelangi'];

        $response = Http::timeout(60)
            ->connectTimeout(30)
            ->retry(3, 2000)
            ->withOptions([
                'curl' => [CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4],
            ])
            ->withHeaders(['User-Agent' => 'PerpustakaanDigital/1.0 (tugas kuliah)'])
            ->get('https://openlibrary.org/search.json', $pencarian + [
                'limit'  => 10,
                'fields' => 'title,author_name,publisher,publish_place,first_publish_year',
            ]);

        $json = $response->json();

        $total = $json['numFound'] ?? 0;   
        $buku  = $json['docs'] ?? [];      

        return view('penerbit.referensi', compact('total', 'buku', 'nama'));
    }
}