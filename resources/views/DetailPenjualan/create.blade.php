@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <h3>Tambah Detail Penjualan</h3>

    <form action="{{ route('detailpenjualan.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Penjualan</label>
            <select name="penjualan_id" class="form-control" required>
                <option value="">-- Pilih Penjualan --</option>
                @foreach($penjualans as $p)
                <option value="{{ $p->id }}">{{ $p->TanggalPenjualan }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Produk</label>
            <select name="produk_id" class="form-control" required>
                <option value="">-- Pilih Produk --</option>
                @foreach($produks as $prd)
                <option value="{{ $prd->id }}">{{ $prd->NamaProduk }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="jumlah" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Subtotal</label>
            <input type="number" name="subtotal" class="form-control" required>
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('detailpenjualan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
