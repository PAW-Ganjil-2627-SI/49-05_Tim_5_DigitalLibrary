<h1>Referensi Penerbit Buku (Open Library)</h1>

<p>Total data ditemukan: {{ $total }}</p>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Penulis</th>
            <th>Penerbit</th>
            <th>Wilayah/Tempat Terbit</th>
            <th>Tahun Terbit Pertama</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($buku as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item['title'] ?? '-' }}</td>
                <td>{{ isset($item['author_name']) ? implode(', ', $item['author_name']) : '-' }}</td>
                <td>{{ isset($item['publisher']) ? implode(', ', array_slice($item['publisher'], 0, 3)) : '-' }}</td>
                <td>{{ isset($item['publish_place']) ? implode(', ', array_slice($item['publish_place'], 0, 3)) : '-' }}</td>
                <td>{{ $item['first_publish_year'] ?? '-' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>