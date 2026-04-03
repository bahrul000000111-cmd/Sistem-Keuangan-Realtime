@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Divisi Baru</h1>
    <a href="{{ route('divisi.index') }}" class="btn btn-secondary mb-3">Kembali</a>

    <form action="{{ route('divisi.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="nama_divisi">Nama Divisi</label>
            <input type="text" class="form-control @error('nama_divisi') is-invalid @enderror" id="nama_divisi" name="nama_divisi" value="{{ old('nama_divisi') }}" required>
            @error('nama_divisi')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi') }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary mt-3">Simpan</button>
    </form>
</div>
@endsection