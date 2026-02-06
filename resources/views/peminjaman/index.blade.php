@extends('layouts.app')

@section('title','Data Peminjaman')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Data Peminjaman</h4>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createPeminjamanModal">
            + Peminjaman
        </button>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Anggota</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th width="160">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($peminjaman as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->anggota->nama }}</td>
                <td>{{ $item->buku->judul_buku }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') }}</td>
                <td>
                    {{ $item->tanggal_kembali
                        ? \Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y')
                        : '-' }}
                </td>
                <td>
                    @if($item->tanggal_kembali)
                    <span class="badge bg-success">Dikembalikan</span>
                    @else
                    <span class="badge bg-warning text-dark">Dipinjam</span>
                    @endif
                </td>
                <td>
                    @if(!$item->tanggal_kembali)
                    <button class="btn btn-success btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#kembaliModal{{ $item->id }}">
                        Kembalikan
                    </button>
                    @endif

                    <button class="btn btn-danger btn-sm mt-2"
                        data-bs-toggle="modal"
                        data-bs-target="#hapusPeminjamanModal{{ $item->id }}">
                        Hapus
                    </button>
                </td>
            </tr>

            @include('peminjaman._modal_kembali', ['peminjaman' => $item])
            @include('peminjaman._modal_delete', ['peminjaman' => $item])


            @empty
            <tr>
                <td colspan="7" class="text-center text-muted">
                    Belum ada data peminjaman
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@include('peminjaman._create_modal')

@endsection
