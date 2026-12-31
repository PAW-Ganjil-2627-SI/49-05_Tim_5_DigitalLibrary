@extends('layouts.app')
@section('title', 'Prakiraan Cuaca BMKG')

@section('content')
    <header>
        <div>
            <p class="eyebrow">PERPUSTAKAAN DIGITAL</p>
            <h1>Prakiraan Cuaca BMKG</h1>
            <p>Informasi prakiraan cuaca wilayah {{ $lokasi }}.</p>

            <a class="button" href="{{ route('area.index') }}">
                Kembali ke Daftar Area
            </a>
        </div>
    </header>

    <section class="card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Waktu Prakiraan</th>
                    <th>Suhu</th>
                    <th>Kondisi Cuaca</th>
                    <th>Kelembapan</th>
                    <th>Kecepatan Angin</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($daftar as $hari)
                    @foreach ($hari as $item)
                        <tr>
                            <td>{{ $item['local_datetime'] }}</td>
                            <td>{{ $item['t'] }} °C</td>
                            <td>
                                <span class="badge">
                                    {{ $item['weather_desc'] }}
                                </span>
                            </td>
                            <td>{{ $item['hu'] }}%</td>
                            <td>{{ $item['ws'] }} km/jam</td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    </section>

    <p>Sumber: BMKG</p>
@endsection