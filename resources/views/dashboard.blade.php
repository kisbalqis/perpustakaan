@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<h4 class="mb-4">Dashboard</h4>
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <small class="text-muted">Total Anggota</small>
                <h3>{{ $totalAnggota }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <small class="text-muted">Total Buku</small>
                <h3>{{ $totalBuku }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <small class="text-muted">Peminjaman Aktif</small>
                <h3>{{ $peminjamanAktif }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <h6 class="mb-3">Rekap Peminjaman 4 Minggu Terakhir</h6>
        <canvas id="chartPeminjaman"></canvas>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('chartPeminjaman');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Minggu -3', 'Minggu -2', 'Minggu -1', 'Minggu Ini'],
            datasets: [{
                label: 'Jumlah Peminjaman',
                data: @json($rekapMingguan),
                backgroundColor: '#0d6efd'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
</script>
@endpush
