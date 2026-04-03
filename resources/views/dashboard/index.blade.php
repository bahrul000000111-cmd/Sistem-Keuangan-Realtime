@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Dashboard & Laporan Realisasi</h1>
    <hr>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>Grafik Pengeluaran per Divisi</h5>
                </div>
                <div class="card-body">
                    <canvas id="myChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
    <div class="card-header">
        <h5>Ringkasan Data</h5>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <tbody>
                <tr>
                    <td><strong>Total SPM</strong></td>
                    <td class="text-right">
                        <span class="badge bg-primary rounded-pill fs-6">{{ $total_spm }}</span>
                    </td>
                </tr>
                <tr>
                    <td><strong>Disetujui</strong></td>
                    <td class="text-right">
                        <span class="badge bg-success rounded-pill fs-6">{{ $disetujui }}</span>
                    </td>
                </tr>
                <tr>
                    <td><strong>Pending</strong></td>
                    <td class="text-right">
                        <span class="badge bg-warning rounded-pill fs-6">{{ $pending }}</span>
                    </td>
                </tr>
                <tr>
                    <td><strong>Ditolak</strong></td>
                    <td class="text-right">
                        <span class="badge bg-danger rounded-pill fs-6">{{ $ditolak }}</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
        </div>
    </div>
</div>
@endsection

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Tunggu halaman load dulu baru jalanin script
    window.onload = function() {
        const ctx = document.getElementById('myChart');
        
        if(ctx) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: {!! $labels->isEmpty() ? "[]" : json_encode($labels) !!},
                    datasets: [{
                        label: 'Total Pengeluaran (Rp)',
                        data: {!! $values->isEmpty() ? "[]" : json_encode($values) !!},
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.7)',
                            'rgba(54, 162, 235, 0.7)',
                            'rgba(255, 206, 86, 0.7)',
                            'rgba(75, 192, 192, 0.7)',
                            'rgba(153, 102, 255, 0.7)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }
    }
</script>