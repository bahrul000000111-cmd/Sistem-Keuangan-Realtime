@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mt-4 mb-4">SPM yang Sudah Dihapus</h1>
    <a href="{{ route('spm.index') }}" class="btn btn-secondary mb-3">Kembali ke Daftar SPM</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor SPM</th>
                <th>Divisi</th>
                <th>Tanggal Dihapus</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($spms as $key => $spm)
            <tr>
                <td>{{ $key+1 }}</td>
                <td>{{ $spm->nomor_spm }}</td>
                <td>{{ $spm->nama_divisi }}</td>
                <td>{{ date('d-m-Y H:i', strtotime($spm->deleted_at)) }}</td>
                <td>
                    <a href="{{ route('spm.restore', $spm->id) }}" class="btn btn-sm btn-success">Restore</a>
                    <!-- Kalau mau hapus permanen juga bisa tambahin tombol ini: -->
                    <form action="{{ route('spm.forceDelete', $spm->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin mau hapus permanen? Data tidak bisa dikembalikan lagi!')">Hapus Permanen</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection