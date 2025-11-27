@extends('layouts.master')

@section('content')

<div class="pc-container">
    <div class="pc-content">

        <h3 class="mb-4">Tambah Produk</h3>

        <div class="card">
            <div class="card-body">

                <form action="{{ route('produk.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    {{-- Nama Produk --}}
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" name="NamaProduk" required>
                    </div>

                    {{-- Foto --}}
                    <div class="mb-3">
                        <label class="form-label">Foto Produk</label>
                        <input type="file" class="form-control" name="Foto" accept="image/*">
                    </div>

                    {{-- Jenis Produk --}}
                    <div class="mb-3">
                        <label class="form-label">Jenis Produk</label>
                        <select class="form-control" name="JenisID" required>
                            <option value="">Pilih Jenis Produk</option>
                            @foreach($jenisproduks as $jenis)
                                <option value="{{ $jenis->id }}">{{ $jenis->NamaJenis }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Harga --}}
                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" step="0.01" class="form-control" name="Harga" required>
                    </div>

                    {{-- Stok --}}
                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" class="form-control" name="Stok" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('produk.index') }}" class="btn btn-secondary">Kembali</a>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
