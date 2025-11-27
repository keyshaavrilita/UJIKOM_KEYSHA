@extends('layouts.master')

@section('content')
<div class="container mt-4 d-flex justify-content-center">
    <div class="card shadow-lg border-0" style="width: 420px; border-radius: 15px;">

        <div class="card-header text-center bg-primary text-white" style="border-top-left-radius: 15px; border-top-right-radius: 15px;">
            <h5 class="mb-0"><strong>Struk Pembelian</strong></h5>
        </div>

        <div class="card-body">

            <div class="text-center">
                <h6 class="mb-0"><strong>Butik Style & Grace</strong></h6>
                <p class="small text-muted">Jl. Melati No.21 - Bandung</p>
            </div>

            <hr>

            <p><strong>Tanggal :</strong> {{ $penjualan->TanggalPenjualan }}</p>
            <p><strong>Transaksi ID :</strong> {{ $penjualan->id }}</p>
            <p><strong>Pelanggan :</strong> {{ $penjualan->pelanggan->NamaPelanggan }}</p>

            <hr>

            <!-- LIST PRODUK -->
            @foreach ($penjualan->detailpenjualan as $d)
                <div class="d-flex justify-content-between mb-1">
                    <span>{{ $d->produk->NamaProduk }} ({{ $d->qty }}x)</span>
                    <span>Rp{{ number_format($d->subtotal) }}</span>
                </div>
            @endforeach

            <hr>

            <div class="d-flex justify-content-between">
                <strong>Subtotal</strong>
                <strong>Rp{{ number_format($penjualan->TotalHarga) }}</strong>
            </div>

            <div class="d-flex justify-content-between">
                <span>Diskon ({{ $penjualan->diskon }}%)</span>
                <span>Rp{{ number_format($penjualan->TotalHarga * ($penjualan->diskon/100)) }}</span>
            </div>

            <div class="d-flex justify-content-between mt-2">
                <strong>Total</strong>
                <strong class="text-dark">
                    Rp{{ number_format($penjualan->TotalHarga - ($penjualan->totalharga * ($penjualan->diskon/100))) }}
                </strong>
            </div>

            <div class="d-flex justify-content-between">
                <span>Tunai</span>
                <span>Rp{{ number_format($penjualan->tunai) }}</span>
            </div>

            <div class="d-flex justify-content-between">
                <span>Kembalian</span>
                <span>Rp{{ number_format($penjualan->kembalian) }}</span>
            </div>

            <hr>

            <p class="text-center big text-muted mt-3">Terima kasih telah berbelanja!</p>

            <!-- Tombol Print -->
            <div class="text-center mt-3">
                <button onclick="window.print()" class="btn btn-primary px-4">
                    <i class="bi bi-printer"></i> Print Struk
                </button>
            </div>

        </div>
    </div>
</div>
@endsection
