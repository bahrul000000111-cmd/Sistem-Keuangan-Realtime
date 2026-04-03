@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mt-4 mb-4">Status SPM Saya</h1>
    <a href="{{ route('spm.create') }}" class="btn btn-primary mb-3">Buat SPM Baru</a>
    <a href="{{ route('spm.index') }}" class="btn btn-secondary mb-3">Lihat Semua SPM</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($spms->isEmpty())
        <div class="alert alert-info">Kamu belum membuat SPM apapun. Silakan buat SPM baru!</div>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor SPM</th>
                    <th>Divisi</th>
                    <th>Tanggal Upload</th>
                    <th>Total Nilai</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($spms as $key => $spm)
                <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $spm->nomor_spm }}</td>
                    <td>{{ $spm->divisi->nama_divisi }}</td>
                    <td>{{ date('d-m-Y', strtotime($spm->created_at)) }}</td>
                    <td>Rp {{ number_format($spm->total_nilai, 0, ',', '.') }}</td>
                    <td>
                        @if($spm->status == 'draft')
                            <span class="badge bg-secondary">Draft (Menunggu Verifikasi)</span>
                        @elseif($spm->status == 'pending')
                            <span class="badge bg-warning">Pending (Dalam Proses)</span>
                        @elseif($spm->status == 'disetujui')
                            <span class="badge bg-success">Disetujui</span>
                        @elseif($spm->status == 'ditolak')
                            <span class="badge bg-danger">Ditolak</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('spm.show', $spm->id) }}" class="btn btn-sm btn-info">Lihat Detail</a>
                        @if($spm->status == 'draft')
                            <a href="{{ route('spm.edit', $spm->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection