@extends('layouts.katalog')
@section('title', 'Daftar Fasilitas & Area')
@section('content')
    <header class="mb-4">
        <h1>Data Fasilitas Area</h1>
        <p class="text-secondary">Kelola informasi fasilitas dan area perpustakaan dalam satu tempat.</p>
    </header>

    @if(session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <section class="card card-body">
        @auth
            @can('tambah-area')
                <a class="btn btn-primary mb-3 align-self-start" href="{{ route('area.create') }}">+ Tambah Area</a>
            @endcan
        @endauth
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama Area</th>
                    <th>Nomor Lantai</th>
                    <th>Fasilitas</th>
                    <th>Ketersediaan Area</th>@auth<th>Aksi</th>@endauth
                </tr>
            </thead>
            <tbody>
                @forelse($areas as $area)
                    <tr>
                        <td>{{ $area->nama_area }}</td>
                        <td>{{ $area->nomor_lantai }}</td>
                        <td>{{ $area->ada_stopkontak ? 'Stopkontak ' : '' }}{{ $area->ada_wifi ? 'WiFi' : '' }}{{ !$area->ada_stopkontak && !$area->ada_wifi ? '-' : '' }}
                        </td>
                        <td><span
                                class="badge {{ $area->ketersediaan_area === 'tersedia' ? 'text-bg-info' : 'text-bg-secondary' }}">{{ ucfirst($area->ketersediaan_area) }}</span>
                        </td>

                        @auth
                            <td>
                                <div class="d-flex gap-1">
            @can('edit-area')
    <a class="btn btn-sm btn-outline-primary" href="{{ route('area.edit', $area) }}">Edit</a>
        @endcan                                
            @can('hapus-area')
                                        <form class="m-0" method="POST" action="{{ route('area.destroy', $area) }}"
                                            onsubmit="return confirm('Yakin hapus area ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        @endauth
                    </tr>
                @empty
                        <tr>
                            <td colspan="{{ auth()->check() ? 5 : 4 }}">Belum ada data area.</td>
                    </tr>@endforelse
            </tbody>
            </table>
        </div>
    </section>
@endsection