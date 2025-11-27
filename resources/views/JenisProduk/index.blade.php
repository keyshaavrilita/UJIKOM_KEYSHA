@extends('layouts.master')

@section('content')
<div class="pc-container">
    <div class="pc-content">

        <h3 class="mb-4">Data Jenis Produk</h3>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>NAMA JENIS</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($jenisproduks as $jp)
                        <tr>
                            <td>{{ $jp->NamaJenis }}</td>
                            <td class="text-center">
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
