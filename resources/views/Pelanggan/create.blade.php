@extends('layouts.master')

@section('content')

<div class="pc-container">
    <div class="pc-content">

        <h3 class="mb-4">Tambah Pelanggan</h3>

        <div class="card">
            <div class="card-body">

                <form action="{{ route('pelanggan.store') }}" method="POST">
                    @csrf

                    {{-- Nama Pelanggan --}}
                    <div class="mb-3">
                        <label class="form-label">Nama Pelanggan</label>
                        <input type="text" name="NamaPelanggan" class="form-control" required>
                    </div>

                    {{-- No Telp --}}
                    <div class="mb-3">
                        <label class="form-label">No Telp</label>
                        <input type="text" name="NomorTelepon" class="form-control" value="{{ old('NomorTelepon')}}" required>
                    </div>

                    {{-- Alamat --}}
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="Alamat" class="form-control" rows="3"></textarea>
                    </div>

                    <button class="btn btn-primary">Simpan</button>
                    <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">Kembali</a>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
