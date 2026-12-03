<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
{
    public function index()
    {
        try {
            $response = Http::connectTimeout(5)
                ->timeout(10)
                ->get(
                    'https://api.bmkg.go.id/publik/prakiraan-cuaca',
                    ['adm4' => '32.04.12.2005']
                );

            $response->throw();

            $json = $response->json();

            $lokasi = $json['lokasi']['desa'] ?? 'Tidak diketahui';
            $daftar = $json['data'][0]['cuaca'] ?? [];
            $error = null;

        } catch (\Exception $e) {
            $lokasi = 'Tidak tersedia';
            $daftar = [];
            $error = 'API BMKG sedang tidak dapat diakses.';
        }

        return view('cuaca', compact('lokasi', 'daftar', 'error'));
    }
}
