@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mt-4 mb-4">Edit Divisi Perusahaan</h1>
    <a href="{{ route('divisi.index') }}" class="btn btn-secondary mb-3">Kembali</a>

    <form action="{{ route('divisi.update', $divisi->id) }}" method="POST">
        @csrf
        @method('PUT') <!-- Wajib untuk update data -->
        
        <div class="form-group">
            <label>Nama Divisi</label>
            <input type="text" name="nama_divisi" class="form-control" value="{{ $divisi->nama_divisi }}" required>
            @error('nama_divisi')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control">{{ $divisi->deskripsi }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update Divisi</button>
    </form>
</div>
@endsection