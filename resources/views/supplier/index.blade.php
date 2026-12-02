<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mitra Supplier - Perpustakaan Digital</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #eef3f8; color: #1f2937; margin: 0; padding: 24px; }
        .wrapper { max-width: 1080px; margin: 0 auto; background: #f8fafc; border-radius: 12px; padding: 22px 26px 28px; box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08); border: 1px solid #e2e8f0; }
        .header-top { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; border-bottom: 2px solid #0f766e; padding-bottom: 14px; margin-bottom: 22px; }
        .header-title { display: flex; align-items: center; gap: 10px; font-size: 24px; font-weight: 700; color: #1e293b; margin: 0; }
        .header-actions { display: flex; align-items: center; gap: 10px; }
        .badge-readonly { background-color: #e6fffa; color: #0f766e; border: 1px solid #99f6e4; border-radius: 999px; padding: 6px 12px; font-size: 12px; font-weight: 600; }
        .btn-logout { background-color: #dc2626; color: #ffffff; border: none; border-radius: 6px; padding: 9px 16px; font-size: 14px; font-weight: 600; cursor: pointer; }
        .btn-logout:hover { background-color: #b91c1c; }
        .panel { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 18px 20px 22px; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04); }
        .panel-header { font-size: 17px; font-weight: 700; color: #0f172a; padding-bottom: 12px; border-bottom: 1px solid #cbd5e1; margin-bottom: 18px; }
        .grid-top { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 14px; }
        .grid-bottom { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; }
        .info-card { display: flex; align-items: center; gap: 12px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 14px; }
        .icon-box { width: 40px; height: 40px; border-radius: 8px; background: #eff6ff; color: #3b82f6; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
        .info-label { font-size: 12px; color: #64748b; margin-bottom: 3px; }
        .info-value { font-size: 15px; font-weight: 700; color: #0f172a; word-break: break-word; }
        .empty-note { margin-top: 14px; padding: 10px 14px; border-radius: 8px; background-color: #fffbeb; border: 1px solid #fde68a; color: #92400e; font-size: 13px; }
        @media (max-width: 768px) { .grid-top, .grid-bottom { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
@php
    // Menangkap variabel dari controller (baik bernama $mitra, $penerbit, atau $supplier)
    $data = $mitra ?? $penerbit ?? $supplier ?? null;

    // Cadangan otomatis jika controller belum mengirimkan data
    if (!$data && class_exists(\App\Models\Penerbit::class)) {
        $userEmail = auth()->user()->email ?? null;
        $data = $userEmail
            ? \App\Models\Penerbit::where('email_sales', $userEmail)->first()
            : null;

        if (!$data) {
            $data = \App\Models\Penerbit::first();
        }
    }

    $namaPenerbit = $data && filled($data->nama_penerbit) ? $data->nama_penerbit : '-';
    $wilayahAsal  = $data && filled($data->wilayah_asal) ? $data->wilayah_asal : '-';
    $alamat       = $data && filled($data->alamat) ? $data->alamat : '-';
    $teleponSales = $data && filled($data->telepon_sales) ? $data->telepon_sales : '-';
    $emailSales   = $data && filled($data->email_sales) ? $data->email_sales : '-';
@endphp

<div class="wrapper">
    <div class="header-top">
        <h1 class="header-title">
            <span>🗂️</span>
            <span>Profil Mitra Supplier - Perpustakaan Digital</span>
        </h1>
        <div class="header-actions">
            <span class="badge-readonly">Mode Baca Saja</span>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-logout">↪ Logout</button>
            </form>
        </div>
    </div>

    <div class="panel">
        <div class="panel-header">📋 Informasi Data Penerbit / Supplier</div>

        <div class="grid-top">
            <div class="info-card">
                <div class="icon-box">🏢</div>
                <div>
                    <div class="info-label">Nama Penerbit / Supplier</div>
                    <div class="info-value">{{ $namaPenerbit }}</div>
                </div>
            </div>

            <div class="info-card">
                <div class="icon-box">🌐</div>
                <div>
                    <div class="info-label">Asal Daerah</div>
                    <div class="info-value">{{ $wilayahAsal }}</div>
                </div>
            </div>

            <div class="info-card">
                <div class="icon-box">📍</div>
                <div>
                    <div class="info-label">Alamat</div>
                    <div class="info-value">{{ $alamat }}</div>
                </div>
            </div>
        </div>

        <div class="grid-bottom">
            <div class="info-card">
                <div class="icon-box">📞</div>
                <div>
                    <div class="info-label">No. Telepon</div>
                    <div class="info-value">{{ $teleponSales }}</div>
                </div>
            </div>

            <div class="info-card">
                <div class="icon-box">✉️</div>
                <div>
                    <div class="info-label">Email</div>
                    <div class="info-value">{{ $emailSales }}</div>
                </div>
            </div>
        </div>

        @if (! $data)
            <div class="empty-note">
                Data mitra penerbit belum tersedia di sistem. Data akan muncul otomatis setelah diinput oleh Admin.
            </div>
        @endif
    </div>
</div>
</body>
</html>
