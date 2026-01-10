@extends('layouts.app')

@section('title', 'Edit Pesanan')

@section('content')
<div class="container py-5">
    <h3 class="mb-4">Edit Pesanan #{{ $order->id }}</h3>

    <div class="card">
        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('orders.update', $order->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Status Pesanan</label>
                    <input type="text" class="form-control" value="{{ $order->status }}" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat Pengiriman</label>
                    <textarea name="shipping_addr" class="form-control" rows="3" required>{{ $order->shipping_addr }}</textarea>
                </div>

                <button class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="/cart" class="btn btn-secondary">
                    Kembali
                </a>
            </form>

        </div>
    </div>
</div>
@endsection
