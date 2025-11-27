@extends('layouts.master')

@section('content')
<div class="pc-container">
    <div class="pc-content">

        <h3 class="mb-3">Daftar Pelanggan</h3>

        <a href="{{ route('pelanggan.create') }}" class="btn btn-primary mb-3">
            <i class="bi bi-plus-circle"></i> Tambah Pelanggan
        </a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pelanggan</th>
                            <th>Alamat</th>
                            <th>No Telepon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pelanggans as $p)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $p->NamaPelanggan }}</td>
                            <td>{{ $p->Alamat }}</td>
                            <td>{{ $p->NomorTelepon }}</td>
                            <td>
                                <a href="{{ route('pelanggan.edit', $p->id) }}"
                                   class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i> Edit</a>

                                <form action="{{ route('pelanggan.destroy', $p->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Hapus pelanggan ini?')"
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
