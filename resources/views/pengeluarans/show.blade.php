<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Detail Pengeluaran</title>
</head>
<body style="font-family:Arial; padding:20px;">
    <h2>Detail Pengeluaran</h2>

    <p><b>Tanggal:</b> {{ $pengeluaran->tanggal->format('Y-m-d') }}</p>
    <p><b>Jenis:</b> {{ ucfirst($pengeluaran->jenis) }}</p>
    <p><b>Kategori:</b> {{ $pengeluaran->kategori }}</p>
    <p><b>Deskripsi:</b> {{ $pengeluaran->deskripsi ?? '-' }}</p>
    <p><b>Jumlah:</b> Rp {{ number_format($pengeluaran->jumlah, 0, ',', '.') }}</p>
    <p><b>Metode:</b> {{ $pengeluaran->metode_pembayaran ?? '-' }}</p>

    <p><b>Bukti:</b>
        @if($pengeluaran->bukti)
            <a href="{{ asset('storage/'.$pengeluaran->bukti) }}" target="_blank">Buka bukti</a>
        @else
            -
        @endif
    </p>

    <a href="{{ route('pengeluarans.edit', $pengeluaran->id) }}">Edit</a> |
    <a href="{{ route('pengeluarans.index') }}">Kembali</a>
</body>
</html>
