@extends('layouts.master')

@section('content')
<div class="pc-container">
    <div class="pc-content">
        <div class="container-fluid mt-4">

            <h3 class="fw-bold mb-4 text-primary text-center">Dashboard Butik Style & Grace</h3>

            <!-- Statistik Atas -->
            <div class="row g-4 mb-4">

                <div class="col-md-3">
                    <div class="card shadow-lg border-0 rounded-3">
                        <div class="card-body bg-primary text-white rounded-3 d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase">Total Produk</h6>
                                <h2 class="fw-bold">{{ $totalProduk }}</h2>
                            </div>
                            <i class="bi bi-bag fs-1 opacity-75"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card shadow-lg border-0 rounded-3">
                        <div class="card-body bg-success text-white rounded-3 d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase">Total Pelanggan</h6>
                                <h2 class="fw-bold">{{ $totalPelanggan }}</h2>
                            </div>
                            <i class="bi bi-people fs-1 opacity-75"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card shadow-lg border-0 rounded-3">
                        <div class="card-body bg-warning text-white rounded-3 d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase">Total Penjualan</h6>
                                <h2 class="fw-bold">{{ $totalPenjualan }}</h2>
                            </div>
                            <i class="bi bi-cart-check fs-1 opacity-75"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card shadow-lg border-0 rounded-3">
                        <div class="card-body bg-info text-white rounded-3 d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase">Detail Penjualan</h6>
                                <h2 class="fw-bold">{{ $totalDetail }}</h2>
                            </div>
                            <i class="bi bi-receipt fs-1 opacity-75"></i>
                        </div>
                    </div>
                </div>

            </div>

            <hr>

            <!-- Menu Navigasi -->
            <div class="row g-4">

                <div class="col-md-3">
                    <div class="card shadow border-0 rounded-4 h-100">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-bag fs-1 text-primary"></i>
                            <h5 class="mt-3">Produk</h5>
                            <p>Kelola seluruh produk butik.</p>
                            <a href="{{ route('produk.index') }}" class="btn btn-primary w-100 rounded-pill"><i class="bi bi-eye"></i> Lihat</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card shadow border-0 rounded-4 h-100">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-people fs-1 text-success"></i>
                            <h5 class="mt-3">Pelanggan</h5>
                            <p>Kelola data pelanggan tetap.</p>
                            <a href="{{ route('pelanggan.index') }}" class="btn btn-success w-100 rounded-pill">Lihat</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card shadow border-0 rounded-4 h-100">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-cart-check fs-1 text-warning"></i>
                            <h5 class="mt-3">Penjualan</h5>
                            <p>Kelola transaksi penjualan.</p>
                            <a href="{{ route('penjualan.index') }}" class="btn btn-warning w-100 rounded-pill text-white"><i class="bi bi-eye"></i> Lihat</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card shadow border-0 rounded-4 h-100">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-receipt fs-1 text-info"></i>
                            <h5 class="mt-3">Detail Penjualan</h5>
                            <p>Kelola tiap item transaksi.</p>
                            <a href="{{ route('detailpenjualan.index') }}" class="btn btn-info w-100 rounded-pill text-white"><i class="bi bi-eye"></i> Lihat</a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>
@endsection
