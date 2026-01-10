<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Produk</title>
</head>

<body style="font-family:Arial; padding:20px;">
<h2>Edit Produk / Update Stok</h2>

@if($errors->any())
<div style="background:#ffe8e8; padding:10px; border:1px solid #d67b7b; margin-bottom:10px;">
    <ul>
        @foreach($errors->all() as $e)
            <li>{{ $e }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <p>
        Nama Produk<br>
        <input type="text" name="nama" value="{{ old('nama', $product->nama) }}" required>
    </p>

    <p>
        Category<br>
        <input type="text" name="category" value="{{ old('category', $product->category) }}">
    </p>

    <p>
        Deskripsi<br>
        <textarea name="deskripsi" rows="3">{{ old('deskripsi', $product->deskripsi) }}</textarea>
    </p>

    <p>
        Harga (Rp)<br>
        <input type="number" name="harga" value="{{ old('harga', $product->harga) }}" min="0" required>
    </p>

    <p>
        Stok<br>
        <input type="number" name="stok" value="{{ old('stok', $product->stok) }}" min="0" required>
    </p>

    <p>
        Image URL / Path<br>
        <input
            type="text"
            name="image_url"
            value="{{ old('image_url', $product->image_url) }}"
            placeholder="contoh: product_images/abc.png atau https://..."
        >
    </p>

    <p>
        Upload Gambar Baru (opsional)<br>
        <input type="file" name="gambar">
    </p>

    <p>
        Gambar Saat Ini:
        @if($product->gambar)
            <a href="{{ asset('storage/'.$product->gambar) }}" target="_blank">Lihat</a>
        @else
            -
        @endif
    </p>

    <p>
        <label>
            <input
                type="checkbox"
                name="is_promo"
                value="1"
                {{ old('is_promo', $product->is_promo) ? 'checked' : '' }}
            >
            Produk Promo
        </label>
    </p>

    <button type="submit">Update</button>
    <a href="{{ route('admin.products.index') }}">Kembali</a>
</form>

</body>
</html>
