@extends('layouts.app')

@section('content')

<div class="alert alert-info mb-3">
Ini adalah daftar SPM yang kamu buat. Silakan pantau statusnya ya!
</div>

<div class="container">
    <h1 class="mt-4 mb-4">Daftar Surat Perintah Membayar (SPM)</h1>
    <a href="{{ route('spm.create') }}" class="btn btn-info">Tambah SPM Baru</a>
    <a href="{{ route('spm.trashed') }}" class="btn btn-info">Lihat SPM yang Dihapus</a>

   @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- TARUH DI ATAS TABEL --}}
<div class="alert alert-light border mb-3">
    <strong>Pengupload:</strong> {{ Auth::user()->name }}
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Nomor SPM</th>
            <th>Divisi</th>
            <th>Tanggal</th>
            <th>Total Nilai</th>
            <th>Diperiksa Oleh</th>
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
            <td>{{ date('d-m-Y', strtotime($spm->tanggal_spm)) }}</td>
            <td>Rp {{ number_format($spm->total_nilai, 0, ',', '.') }}</td>
            <td>
                @if($spm->staff)
                    {{ $spm->staff->name }}
                @else
                    <em class="text-muted">- Belum Diperiksa -</em>
                @endif
            </td>
            <td>
                {{-- Kode status seperti biasa --}}
                @if($spm->status == 'draft')
                    <span class="badge bg-secondary">Draft</span>
                @elseif($spm->status == 'pending')
                    <span class="badge bg-warning">Pending</span>
                @elseif($spm->status == 'disetujui')
                    <span class="badge bg-success">Disetujui</span>
                @elseif($spm->status == 'ditolak')
                    <span class="badge bg-danger">Ditolak</span>
                @endif
            </td>
            <td>
                {{-- Tombol aksi --}}
                <a href="{{ route('spm.show', $spm->id) }}" class="btn btn-sm btn-info">Lihat</a>
                @if($spm->status == 'draft')
                    <a href="{{ route('spm.edit', $spm->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('spm.destroy', $spm->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">Hapus</button>
                    </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>
@endsection