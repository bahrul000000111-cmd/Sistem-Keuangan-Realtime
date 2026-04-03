@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mt-4 mb-4">Detail Divisi</h1>
    <a href="{{ route('divisi.index') }}" class="btn btn-secondary mb-3">Kembali</a>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Nama Divisi: {{ $divisi->nama_divisi }}</h5>
            <p class="card-text">Deskripsi: {{ $divisi->deskripsi }}</p>
        </div>
    </div>
</div>
@endsection