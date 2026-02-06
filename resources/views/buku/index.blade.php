@extends('layouts.app')

@section('title','Data Buku')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h4>Data Buku</h4>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createBukuModal">
            Tambah Buku
        </button>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Judul Buku</th>
                <th>Penerbit</th>
                <th>Dimensi</th>
                <th>Stock</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($buku as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->judul_buku }}</td>
                <td>{{ $item->penerbit }}</td>
                <td>{{ $item->dimensi }}</td>
                <td>{{ $item->stock }}</td>
                <td>
                    <button class="btn btn-warning btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#editBukuModal{{ $item->id }}">
                        Edit
                    </button>

                    <button class="btn btn-danger btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#hapusBukuModal{{ $item->id }}">
                        Hapus
                    </button>
                </td>
            </tr>
            @include('buku._modal_edit', ['buku' => $item])
            @include('buku._modal_delete', ['buku' => $item])

            @endforeach
        </tbody>
    </table>
</div>
@include('buku._modal_create')

@endsection
