@extends('layouts.app') {{-- sesuaikan layout kamu --}}
@section('content')
<div class="container">
    <h3>Keranjang</h3>

    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    @if(count($cart) == 0)
        <p>Keranjang kosong.</p>
        <a href="{{ url('/catalog') }}" class="btn btn-secondary">Kembali ke Katalog</a>
    @else
        @php $subtotal = 0; @endphp

        <table class="table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart as $item)
                    @php
                        $line = $item['price'] * $item['qty'];
                        $subtotal += $line;
                    @endphp
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>Rp {{ number_format($item['price'],0,',','.') }}</td>
                        <td style="width:160px;">
                            <form action="{{ route('cart.update', $item['id']) }}" method="POST" class="d-flex gap-2">
                                @csrf
                                <input type="number" min="1" name="qty" value="{{ $item['qty'] }}" class="form-control">
                                <button class="btn btn-sm btn-primary">Update</button>
                            </form>
                        </td>
                        <td>Rp {{ number_format($line,0,',','.') }}</td>
                        <td>
                            <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                                @csrf
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <h5>Subtotal: Rp {{ number_format($subtotal,0,',','.') }}</h5>

        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf
            <button class="btn btn-success">Checkout</button>
        </form>
    @endif
</div>
@endsection
