@extends('layouts.master')
@section('content')

<div class="pc-container">
    <div class="pc-content">
        <h3 class="mb-4">Data Produk</h3>

        <a href="{{ route('produk.create') }}" class="btn btn-primary mb-3">
            <i class="bi bi-plus-circle"></i> Tambah Produk
        </a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card tbl-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>FOTO</th>
                                <th>NAMA PRODUK</th>
                                <th>HARGA</th>
                                <th>STOK</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($produks as $p)
                                <tr>
                                    <td>
                                        @if ($p->Foto)
                                            <img src="{{ asset('storage/produk/' . $p->Foto) }}"
                                                alt="Foto Produk"
                                                style="height: 60px; border-radius: 6px;">
                                        @else
                                            <span class="text-muted">Tidak ada</span>
                                        @endif
                                    </td>

                                    <td>{{ $p->NamaProduk }}</td>
                                    <td>Rp {{ number_format($p->Harga, 0, ',', '.') }}</td>
                                    <td>{{ $p->Stok }}</td>

                                    <td>
                                        <a href="{{ route('produk.edit', $p->id) }}"
                                           class="btn btn-warning btn-sm">
                                           <i class="bi bi-pencil"></i> Edit
                                        </a>

                                        <form action="{{ route('produk.destroy', $p->id) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Hapus produk?')">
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

@endsection
