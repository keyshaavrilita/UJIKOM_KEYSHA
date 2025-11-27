@extends('layouts.master')

@section('content')

<div class="pc-container">
    <div class="pc-content">

        <h3 class="mb-4">Edit Produk</h3>

        <div class="card">
            <div class="card-body">

                <form action="{{ route('produk.update', $produk->id) }}"
                      method="POST" enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- Nama Produk --}}
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text"
                               class="form-control"
                               name="NamaProduk"
                               value="{{ $produk->NamaProduk }}"
                               required>
                    </div>

                    {{-- Jenis Produk --}}
                    <div class="mb-3">
                        <label class="form-label">Jenis Produk</label>
                        <select name="JenisID" class="form-control" required>
                            <option value="">Pilih Jenis Produk</option>
                            @foreach($jenisproduks as $jenis)
                                <option value="{{ $jenis->id }}"
                                    {{ $produk->JenisID == $jenis->id ? 'selected' : '' }}>
                                    {{ $jenis->NamaJenis }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Preview Foto Lama --}}
                    @if ($produk->Foto)
                        <div class="mb-3">
                            <label class="form-label">Foto Lama</label><br>
                            <img src="{{ asset('storage/produk/' . $produk->Foto) }}"
                                 alt="Foto Produk"
                                 class="img-thumbnail"
                                 style="width: 150px; border-radius: 10px;">
                        </div>
                    @endif

                    {{-- Upload Foto Baru --}}
                    <div class="mb-3">
                        <label class="form-label">Foto Baru (Opsional)</label>
                        <input type="file" name="Foto" class="form-control">
                    </div>

                    {{-- Harga --}}
                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number"
                               name="Harga"
                               class="form-control"
                               value="{{ $produk->Harga }}"
                               required>
                    </div>

                    {{-- Stok --}}
                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number"
                               name="Stok"
                               class="form-control"
                               value="{{ $produk->Stok }}"
                               required>
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
