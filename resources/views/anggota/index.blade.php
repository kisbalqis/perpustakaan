@extends('layouts.app')

@section('title','Data Anggota')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>Data Anggota</h3>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createAnggotaModal">Tambah Anggota</button>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif


    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No Anggota</th>
                <th>Nama</th>
                <th>Tanggal Lahir</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($anggotas as $anggota)
            <tr>
                <td>{{ $anggota->no_anggota }}</td>
                <td>{{ $anggota->nama }}</td>
                <td>{{ \Carbon\Carbon::parse($anggota->tanggal_lahir)->format('d/m/Y') }}</td>
                <td>
                    <!-- Button Edit -->
                    <button class="btn btn-warning btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#editAnggotaModal{{ $anggota->id }}">
                        Edit
                    </button>

                    <!-- Button Hapus -->
                    <button class="btn btn-danger btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#hapusAnggotaModal{{ $anggota->id }}">
                        Hapus
                    </button>
                </td>
            </tr>

            <!-- Modal Edit -->
            @include('anggota._modal_edit', ['anggota' => $anggota])
            <!-- Modal Hapus -->
            @include('anggota._modal_delete', ['anggota' => $anggota])

            @endforeach
        </tbody>
    </table>
</div>

@include('anggota._modal_create')
@endsection
