@extends('layouts.app') {{-- sesuaikan layout kamu, misal layouts.admin --}}

@section('content')
<div class="container">

    <h3 class="mb-3">Pesanan Masuk</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body table-responsive">

            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Alamat</th>
                        <th>Detail</th>
                        <th>Ubah Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>{{ $order->user->name ?? 'N/A' }}</td>
                            <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td><b>{{ $order->status }}</b></td>
                            <td>{{ $order->shipping_addr ?? '-' }}</td>

                            <td style="min-width: 260px;">
                                @foreach($order->orderDetails as $d)
                                    <div>
                                        - {{ $d->product->name ?? 'Produk' }}
                                        ({{ $d->quantity }}x)
                                        | Rp {{ number_format($d->subtotal, 0, ',', '.') }}
                                    </div>
                                @endforeach
                            </td>

                            <td style="min-width: 200px;">
                                <form method="POST" action="{{ route('admin.orders.status', $order->id) }}">
                                    @csrf
                                    @method('PATCH')

                                    <select name="status" class="form-select form-select-sm mb-2">
                                        @foreach(['Pending','Processing','Shipped','Completed','Canceled'] as $st)
                                            <option value="{{ $st }}" @selected($order->status === $st)>
                                                {{ $st }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <button class="btn btn-sm btn-primary w-100">
                                        Update
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $orders->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
