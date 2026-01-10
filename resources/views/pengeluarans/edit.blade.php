<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Pengeluaran</title>
</head>
<body style="font-family:Arial; padding:20px;">
    <h2>Edit Pengeluaran</h2>

    @if($errors->any())
        <div style="background:#ffe8e8; padding:10px; border:1px solid #d67b7b; margin-bottom:10px;">
            <ul>
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('pengeluarans.update', $pengeluaran->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <p>
            <label>Tanggal</label><br>
            <input type="date" name="tanggal" value="{{ old('tanggal', $pengeluaran->tanggal->format('Y-m-d')) }}" required>
        </p>

        <p>
            <label>Jenis</label><br>
            <select name="jenis" required>
                <option value="operasional" {{ old('jenis', $pengeluaran->jenis)=='operasional'?'selected':'' }}>Operasional</option>
                <option value="produksi" {{ old('jenis', $pengeluaran->jenis)=='produksi'?'selected':'' }}>Produksi</option>
            </select>
        </p>

        <p>
            <label>Kategori</label><br>
            <input type="text" name="kategori" value="{{ old('kategori', $pengeluaran->kategori) }}" required>
        </p>

        <p>
            <label>Deskripsi</label><br>
            <textarea name="deskripsi" rows="3">{{ old('deskripsi', $pengeluaran->deskripsi) }}</textarea>
        </p>

        <p>
            <label>Jumlah (Rp)</label><br>
            <input type="number" name="jumlah" value="{{ old('jumlah', $pengeluaran->jumlah) }}" min="0" required>
        </p>

        <p>
            <label>Metode Pembayaran</label><br>
            <input type="text" name="metode_pembayaran" value="{{ old('metode_pembayaran', $pengeluaran->metode_pembayaran) }}">
        </p>

        <p>
            <label>Bukti baru (opsional)</label><br>
            <input type="file" name="bukti">
        </p>

        <p>
            <b>Bukti saat ini:</b>
            @if($pengeluaran->bukti)
                <a href="{{ asset('storage/'.$pengeluaran->bukti) }}" target="_blank">Lihat</a>
            @else
                -
            @endif
        </p>

        <button type="submit">Update</button>
        <a href="{{ route('pengeluarans.index') }}">Kembali</a>
    </form>
</body>
</html>
