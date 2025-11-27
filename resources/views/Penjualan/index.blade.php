@extends('layouts.master')

@section('content')
<div class="pc-container">
    <div class="pc-content">

        <div class="row">
            <div class="col-md-12">

        <h3 class="mb-3">Data Transaksi Penjualan</h3>

                <a href="{{ route('penjualan.create') }}" class="btn btn-primary mb-3">
                    + Tambah Transaksi
                </a>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="card">
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Pelanggan</th>
                                    <th>Total Harga</th>
                                    <th>Tunai</th>
                                    <th>Kembalian</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($penjualans as $penjualan)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $penjualan->TanggalPenjualan }}</td>
                                    <td>{{ optional($penjualan->pelanggan)->NamaPelanggan }}</td>
                                    <td>Rp {{ number_format($penjualan->TotalHarga, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($penjualan->tunai, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}</td>
                                    <td>
                                        <a href="{{ route('penjualan.edit', $penjualan->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i> Edit</a>

                                        <a href="{{ route('penjualan.struk', $penjualan->id) }}" class="btn btn-info btn-sm" target="_blank"><i class="bi bi-receipt"></i>Cetak Struk</a>

                                        <form action="{{ route('penjualan.destroy', $penjualan->id) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm"
                                                onclick="return confirm('Hapus penjualan?')">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
