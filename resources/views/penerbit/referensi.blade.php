@php
    // ambil data penerbit saja dari hasil API, lalu gabungkan nama yang sama
    $daftar = collect($buku)
        ->flatMap(fn ($b) => collect($b['publisher'] ?? [])->map(fn ($p) => [
            'nama'   => trim($p),
            'tempat' => $b['publish_place'] ?? [],
        ]))
        ->when($nama, fn ($c) => $c->filter(fn ($r) => stripos($r['nama'], $nama) !== false))
        ->groupBy(fn ($r) => mb_strtolower($r['nama']))
        ->map(fn ($g) => [
            'nama'   => $g->first()['nama'],
            'tempat' => $g->pluck('tempat')->flatten()->unique()->take(3)->implode(', ') ?: '-',
        ])
        ->sortBy('nama')
        ->values();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Referensi Penerbit - Perpustakaan Digital</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f6f9; color: #333; margin: 0; padding: 30px; }
        .container { max-width: 1180px; margin: 0 auto; background: #fff; border-radius: 8px; padding: 20px 30px 30px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; border-bottom: 2px solid #3498db; padding-bottom: 14px; margin-bottom: 20px; }
        h2 { margin: 0; color: #2c3e50; font-size: 24px; }
        .btn { display: inline-block; border: none; border-radius: 5px; padding: 10px 18px; font-size: 14px; font-weight: bold; color: #fff; text-decoration: none; cursor: pointer; }
        .btn-hijau { background: #2ecc71; }
        .btn-biru { background: #3498db; }
        .btn-abu { background: #7f8c8d; }
        form { display: flex; gap: 8px; margin-bottom: 10px; }
        input[type=text] { width: 100%; padding: 10px 12px; border: 1px solid #ccc; border-radius: 5px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th { background: #34495e; color: #fff; text-align: left; padding: 12px 15px; }
        td { padding: 12px 15px; border-bottom: 1px solid #ddd; }
        tbody tr:hover { background: #f5f5f5; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>📚 Referensi Penerbit (API) - Perpustakaan Digital</h2>
        <a href="{{ url('/') }}" class="btn btn-abu">← Kembali ke Data Penerbit</a>
    </div>

    <form method="GET">
        <input type="text" name="nama" value="{{ $nama }}" placeholder="Cari nama penerbit, misalnya Bentang">
        <button class="btn btn-hijau">Cari</button>
        <a href="{{ url()->current() }}" class="btn btn-biru">Reset</a>
    </form>

    <input type="text" id="filter" placeholder="Saring nama penerbit atau kota...">

    <p>Penerbit ditemukan: <b>{{ $daftar->count() }}</b></p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Penerbit</th>
                <th>Wilayah/Tempat Terbit</th>
            </tr>
        </thead>
        <tbody id="isi">
            @forelse ($daftar as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p['nama'] }}</td>
                    <td>{{ $p['tempat'] }}</td>
                </tr>
            @empty
                <tr><td colspan="3" style="text-align:center">Data tidak ditemukan</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<script>
document.getElementById('filter').addEventListener('input', e => {
    const kata = e.target.value.toLowerCase();
    document.querySelectorAll('#isi tr').forEach(r => r.hidden = !r.textContent.toLowerCase().includes(kata));
});
</script>
</body>
</html>