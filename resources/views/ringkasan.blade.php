@extends('layouts.katalog')
@section('title', $title)
@section('content')
    <header class="mb-4">
        <h1>{{ $title }}</h1>
        <p class="text-secondary">Informasi publik perpustakaan</p>
    </header>
    <section class="card card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr>
                    @foreach($columns as $column)
                        <th scope="col">{{ $column }}</th>
                    @endforeach
                </tr></thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr><td>{{ $row->label }}</td><td>{{ $row->nilai }}</td></tr>
                    @empty
                        <tr><td colspan="2">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
