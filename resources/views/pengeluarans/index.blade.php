<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Pengeluaran</title>
    <style>
        body{font-family:Arial; padding:20px;}
        table{border-collapse:collapse; width:100%;}
        th,td{border:1px solid #ddd; padding:8px;}
        th{background:#f3f3f3;}
        .row{display:flex; gap:10px; align-items:center; margin-bottom:12px;}
        .btn{padding:6px 10px; border:1px solid #333; text-decoration:none; display:inline-block;}
        .success{background:#e8ffe8; border:1px solid #7bd67b; padding:10px; margin-bottom:10px;}
        .danger{background:#ffe8e8; border:1px solid #d67b7b; padding:10px; margin-bottom:10px;}
    </style>
</head>
<body>
    <h2>Pengeluaran Operasional / Produksi</h2>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <a class="btn" href="{{ route('pengeluarans.create') }}">+ Tambah</a>

        <form method="GET" action="{{ route('pengeluarans.index') }}" style="margin-left:auto;">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari kategori/deskripsi/jenis">
            <button class="btn" type="submit">Cari</button>
            <a class="btn" href="{{ route('pengeluarans.index') }}">Reset</a>
        </form>
    </div>

    <p><b>Total (hasil filter):</b> Rp {{ number_format($total, 0, ',', '.') }}</p>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Kategori</th>
                <th>Jumlah</th>
                <th>Metode</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse($pengeluarans as $p)
            <tr>
                <td>{{ $p->tanggal->format('Y-m-d') }}</td>
                <td>{{ ucfirst($p->jenis) }}</td>
                <td>{{ $p->kategori }}</td>
                <td>Rp {{ number_format($p->jumlah, 0, ',', '.') }}</td>
                <td>{{ $p->metode_pembayaran ?? '-' }}</td>
                <td>
                    <a class="btn" href="{{ route('pengeluarans.show', $p->id) }}">Detail</a>
                    <a class="btn" href="{{ route('pengeluarans.edit', $p->id) }}">Edit</a>
                    <form action="{{ route('pengeluarans.destroy', $p->id) }}" method="POST" style="display:inline;"
                          onsubmit="return confirm('Hapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn" type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div style="margin-top:10px;">
        {{ $pengeluarans->links() }}
    </div>
</body>
</html>
