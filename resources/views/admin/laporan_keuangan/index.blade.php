@extends('layouts.app')

@section('title', 'Laporan Keuangan')

@section('content')
<div class="container py-5">
    <h3 class="mb-4">📊 Laporan Keuangan</h3>

    <div class="row">
        <div class="col-md-4">
            <div class="card border-success mb-3">
                <div class="card-body">
                    <h6>Pendapatan Kotor</h6>
                    <h4 class="text-success">
                        Rp {{ number_format($pendapatanKotor, 0, ',', '.') }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-danger mb-3">
                <div class="card-body">
                    <h6>Total Pengeluaran</h6>
                    <h4 class="text-danger">
                        Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-primary mb-3">
                <div class="card-body">
                    <h6>Laba Bersih</h6>
                    <h4 class="{{ $labaBersih >= 0 ? 'text-primary' : 'text-danger' }}">
                        Rp {{ number_format($labaBersih, 0, ',', '.') }}
                    </h4>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
