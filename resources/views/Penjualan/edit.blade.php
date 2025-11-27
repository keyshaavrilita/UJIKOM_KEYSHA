@extends('layouts.master')

@section('content')
<div class="pc-container">
    <div class="pc-content">

        <h3 class="mb-4">Edit Penjualan</h3>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('penjualan.update', $penjualan->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Tanggal Penjualan</label>
                        <input type="date" name="TanggalPenjualan"
                               value="{{ $penjualan->TanggalPenjualan }}"
                               class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pelanggan</label>
                        <select name="pelanggan_id" class="form-control">
                            @foreach($pelanggans as $p)
                            <option value="{{ $p->id }}" {{ $p->id == $penjualan->pelanggan_id ? 'selected':'' }}>
                                {{ $p->NamaPelanggan }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Total Harga</label>
                        <input type="number" name="TotalHarga"
                               value="{{ $penjualan->TotalHarga }}"
                               class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tunai</label>
                        <input type="number" name="tunai"
                               value="{{ $penjualan->tunai }}"
                               class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kembalian</label>
                        <input type="number" name="kembalian"
                               value="{{ $penjualan->kembalian }}"
                               class="form-control">
                    </div>

                    <button class="btn btn-success">Update</button>
                    <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection
