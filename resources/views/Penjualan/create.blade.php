@extends('layouts.master')

@section('content')

<div class="pc-container">
    <div class="pc-content">

        <h3 class="mb-4">Transaksi Penjualan</h3>

        <div class="card shadow-sm">
            <div class="card-body">

                <form action="{{ route('penjualan.store') }}" method="POST">
                    @csrf

                    <!-- Pilih Pelanggan -->
                    <div class="mb-3">
                        <label class="form-label">Pelanggan</label>
                        <select name="pelanggan_id" class="form-control" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach ($pelanggans as $p)
                                <option value="{{ $p->id }}">{{ $p->NamaPelanggan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Produk -->
                    <div id="produk-list">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Produk</label>
                                <select name="produk_id[]" class="form-control" required>
                                    <option value="">-- Pilih Produk --</option>
                                    @foreach ($produk as $p)
                                        <option value="{{ $p->id }}">
                                            {{ $p->NamaProduk }} - Rp{{ number_format($p->Harga) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Qty</label>
                                <input type="number" name="qty[]" class="form-control" min="1" max="100" value="1" required>
                            </div>
                        </div>
                    </div>

                    <!-- Tambah Produk -->
                    <button type="button" class="btn btn-secondary mb-3" onclick="addProduk()">+ Tambah Produk</button>

                    <!-- Diskon -->
                    <div class="mb-3">
                        <label class="form-label">Diskon (%)</label>
                        <input type="number" name="diskon" value="0" min="0" max="100" class="form-control">
                    </div>

                    <!-- Tunai -->
                    <div class="mb-3">
                        <label class="form-label">Tunai</label>
                        <input type="number" name="tunai" class="form-control" min="0" step="0.01" required>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn btn-primary">Simpan Transaksi</button>

                </form>

            </div>
        </div>

    </div>
</div>

<script>
    function addProduk() {
        let html = `
        <div class="row mb-3">
            <div class="col-md-6">
                <select name="produk_id[]" class="form-control" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($produk as $pr)
                        <option value="{{ $pr->id }}">{{ $pr->NamaProduk }} - Rp{{ number_format($pr->Harga) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <input type="number" name="qty[]" class="form-control" min="1" max="100" value="1" required>
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button type="button" class="btn btn-danger" onclick="this.parentNode.parentNode.remove()">Hapus</button>
            </div>
        </div>`;

        document.getElementById('produk-list').insertAdjacentHTML('beforeend', html);
    }
</script>

@endsection
