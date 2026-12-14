<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman Peralatan Laboratorium</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #222;
        }
        h2 {
            text-align: center;
            margin-bottom: 4px;
        }
        .subtitle {
            text-align: center;
            font-size: 11px;
            color: #555;
            margin-bottom: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px 8px;
            text-align: left;
        }
        th {
            background-color: #f0f0f0;
        }
        .meta {
            margin-bottom: 12px;
            font-size: 11px;
        }
    </style>
</head>
<body>
    <h2>LAPORAN PEMINJAMAN PERALATAN LABORATORIUM</h2>
    <div class="subtitle">Sistem Peminjaman Peralatan Laboratorium — UAS PWL 2026</div>

    <div class="meta">
        <div>Dicetak oleh: <strong>{{ $user->name }}</strong> ({{ strtoupper($user->peran) }})</div>
        <div>Tanggal Cetak: {{ now()->format('d-m-Y H:i') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Kode Alat</th>
                <th>Nama Alat</th>
                <th>Jumlah</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transaksi as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->user->name }}</td>
                    <td>{{ $item->peralatan->kode_alat }}</td>
                    <td>{{ $item->peralatan->nama_alat }}</td>
                    <td>{{ $item->jumlah }}</td>
                    <td>{{ $item->tanggal_pinjam }}</td>
                    <td>{{ $item->tanggal_kembali ?? '-' }}</td>
                    <td>{{ ucfirst($item->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">Tidak ada data transaksi peminjaman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
