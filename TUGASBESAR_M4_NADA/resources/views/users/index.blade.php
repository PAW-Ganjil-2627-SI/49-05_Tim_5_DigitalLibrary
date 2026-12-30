@extends('layouts.app')

@section('title', 'Data Pengguna')

@section('content')
    <header class="mb-4">
        <h1>Data Pengguna</h1>
        <p class="text-secondary">Daftar akun Digital Library. Hanya dapat dilihat admin.</p>
    </header>

    <section class="kartu">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Nomor</th>
                        <th scope="col">Username</th>
                        <th scope="col">Peran</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $user->username }}</td>
                            <td><span class="badge label-kategori">{{ $user->role }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
