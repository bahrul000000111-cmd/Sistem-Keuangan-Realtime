@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Daftar Divisi Perusahaan</h1>
    <a href="{{ route('divisi.create') }}" class="btn btn-primary mb-3">Tambah Divisi</a>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Divisi</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($divisis as $key => $divisi)
            <tr>
                <td>{{ $key+1 }}</td>
                <td>{{ $divisi->nama_divisi }}</td>
                <td>{{ $divisi->deskripsi ?? '-' }}</td>
                <td>
                    <a href="{{ route('divisi.show', $divisi->id) }}" class="btn btn-sm btn-info">Lihat</a>
                    <a href="{{ route('divisi.edit', $divisi->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('divisi.destroy', $divisi->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin mau hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection