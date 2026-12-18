<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    // Menampilkan daftar peminjaman milik customer
    public function index()
    {
        $peminjamans = Peminjaman::with('buku')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('customer.peminjaman.index', compact('peminjamans'));
    }

    // Menampilkan form pengajuan peminjaman
    public function create()
    {
        $bukus = Buku::orderBy('judul')->get();

        return view('customer.peminjaman.create', compact('bukus'));
    }

    // Menyimpan pengajuan peminjaman
    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
            'tanggal_jatuh_tempo' => 'required|date|after:tanggal_pinjam',
            'catatan' => 'nullable|string|max:1000',
        ]);

        Peminjaman::create([
            'user_id' => Auth::id(),
            'buku_id' => $request->buku_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_jatuh_tempo' => $request->tanggal_jatuh_tempo,
            'status' => 'Menunggu Persetujuan',
            'catatan' => $request->catatan,
        ]);

        return redirect()
            ->route('customer.peminjaman.index')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim!');
    }

    // Mengajukan pengembalian buku
    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::where('user_id', Auth::id())
            ->findOrFail($id);

        if ($peminjaman->status !== 'Dipinjam') {
            return back()->with('error', 'Buku ini belum bisa diajukan untuk pengembalian.');
        }

        $peminjaman->update([
            'status' => 'Menunggu Konfirmasi Pengembalian',
        ]);

        return back()->with(
            'success',
            'Pengajuan pengembalian berhasil dikirim kepada Admin!'
        );
    }

    // Menampilkan riwayat peminjaman
    public function riwayat()
    {
        $peminjamans = Peminjaman::with('buku')
            ->where('user_id', Auth::id())
            ->whereIn('status', [
                'Dikembalikan',
                'Ditolak',
            ])
            ->latest()
            ->get();

        return view('customer.peminjaman.riwayat', compact('peminjamans'));
    }
}