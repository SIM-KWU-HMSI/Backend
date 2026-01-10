<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin - Produk</title>
    <style>
        body{font-family:Arial; padding:20px;}
        table{border-collapse:collapse; width:100%;}
        th,td{border:1px solid #ddd; padding:8px;}
        th{background:#f3f3f3;}
        .row{display:flex; gap:10px; align-items:center; margin-bottom:12px;}
        .btn{padding:6px 10px; border:1px solid #333; text-decoration:none; display:inline-block; background:#fff;}
        .success{background:#e8ffe8; border:1px solid #7bd67b; padding:10px; margin-bottom:10px;}
        img{border-radius:6px;}
    </style>
</head>
<body>
    <h2>Manajemen Produk (Admin)</h2>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <a class="btn" href="{{ route('admin.products.create') }}">+ Tambah Produk</a>

        <form method="GET" action="{{ route('admin.products.index') }}" style="margin-left:auto;">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari produk...">
            <button class="btn" type="submit">Cari</button>
            <a class="btn" href="{{ route('admin.products.index') }}">Reset</a>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse($products as $p)
            <tr>
                <td style="width:90px;">
                    @if($p->gambar)
                        <img src="{{ asset('storage/'.$p->gambar) }}" width="70">
                    @else
                        -
                    @endif
                </td>
                <td>{{ $p->nama }}</td>
                <td>Rp {{ number_format($p->harga,0,',','.') }}</td>
                <td><b>{{ $p->stok }}</b></td>
                <td>{{ $p->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                <td>
                    <a class="btn" href="{{ route('admin.products.edit', $p->id) }}">Edit / Stok</a>
                    <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" style="display:inline;"
                          onsubmit="return confirm('Hapus produk ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn" type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada produk.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div style="margin-top:10px;">
        {{ $products->links() }}
    </div>
</body>
</html>
