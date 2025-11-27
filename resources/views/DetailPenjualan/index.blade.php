@extends('layouts.master')

@section('content')
<div class="pc-container">
    <div class="pc-content">

        <h3 class="mb-3">Detail Penjualan</h3>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Penjualan</th>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($detailpenjualans as $d)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $d->penjualan->TanggalPenjualan ?? '-' }}</td>
                            <td>{{ $d->produk->NamaProduk ?? '-' }}</td>
                            <td>{{ $d->jumlah }}</td>
                            <td>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                            <td>
                                <form class="d-inline"
                                      action="{{ route('detailpenjualan.destroy', $d->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Hapus detail?')"
                                            class="btn btn-danger btn-sm">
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
@endsection
