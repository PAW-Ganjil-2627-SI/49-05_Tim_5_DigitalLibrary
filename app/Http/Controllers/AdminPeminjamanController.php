<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\RedirectResponse;

class AdminPeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['user', 'buku'])
            ->latest()
            ->get();

        return view('admin.peminjaman.index', compact('peminjamans'));
    }

    public function setujui($id): RedirectResponse
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status !== 'Menunggu Persetujuan') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $peminjaman->update([
            'status' => 'Dipinjam',
        ]);

        return back()->with('success', 'Pengajuan peminjaman berhasil disetujui.');
    }

    public function tolak($id): RedirectResponse
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status !== 'Menunggu Persetujuan') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $peminjaman->update([
            'status' => 'Ditolak',
        ]);

        return back()->with('success', 'Pengajuan peminjaman berhasil ditolak.');
    }

    public function konfirmasiPengembalian($id): RedirectResponse
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status !== 'Menunggu Konfirmasi Pengembalian') {
            return back()->with('error', 'Pengajuan pengembalian ini belum menunggu konfirmasi.');
        }

        $peminjaman->update([
            'status' => 'Dikembalikan',
            'tanggal_kembali' => now()->toDateString(),
        ]);

        return back()->with('success', 'Pengembalian buku berhasil dikonfirmasi.');
    }
}