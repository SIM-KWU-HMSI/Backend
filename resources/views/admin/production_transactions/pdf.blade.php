<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Produksi</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h2 { margin: 0 0 10px 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background: #f5f5f5; text-align: left; }
    </style>
</head>
<body>
    <h2>Laporan Transaksi Produksi</h2>
    <p>Tanggal cetak: {{ date('d M Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th>Jumlah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $row)
                <tr>
                    <td>{{ $row->id }}</td>
                    <td>{{ $row->date ?? $row->tanggal ?? '-' }}</td>
                    <td>{{ $row->description ?? $row->keterangan ?? '-' }}</td>
                    <td>Rp {{ number_format($row->amount ?? $row->jumlah ?? 0, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center;">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
