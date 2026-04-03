@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Data SPM</h1>
    <a href="{{ route('spm.index') }}" class="btn btn-secondary mb-3">Kembali</a>

    <div class="form-group row">
        <label class="col-sm-2 col-form-label">Dibuat Oleh</label>
        <input type="text" class="form-control" value="{{ $spm->user ? $spm->user->name : 'Tidak Diketahui' }}" 
       readonly>
    </div>

    <form action="{{ route('spm.update', $spm->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label>Nomor SPM</label>
            <input type="text" name="nomor_spm" class="form-control" value="{{ $spm->nomor_spm }}" required>
        </div>

        <div class="form-group">
            <label>Divisi</label>
            <select name="divisi_id" class="form-control" required>
                @foreach($divisis as $divisi)
                <option value="{{ $divisi->id }}" {{ $spm->divisi_id == $divisi->id ? 'selected' : '' }}>
                    {{ $divisi->nama_divisi }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Tanggal SPM</label>
            <input type="date" name="tanggal_spm" class="form-control" value="{{ $spm->tanggal_spm->format('Y-m-d') }}" required>
        </div>

        <div class="form-group">
            <label>Total Nilai</label>
            <input type="number" name="total_nilai" class="form-control" value="{{ $spm->total_nilai }}" required>
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="3">{{ $spm->keterangan }}</textarea>
        </div>

        {{-- BAGIAN INI KHUSUS STAFF & ADMIN --}}
        @if(Auth::user()->role == 'staff' || Auth::user()->role == 'admin')
        <hr>
        <h4>Panel Verifikasi</h4>

        <div class="form-group">
            <label>Ubah Status</label>
            <select name="status" class="form-control" id="statusSelect" required>
                <option value="draft" {{ $spm->status == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="pending" {{ $spm->status == 'pending' ? 'selected' : '' }}>Kirim ke Admin (Pending)</option>
                <option value="disetujui" {{ $spm->status == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="ditolak" {{ $spm->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>

        {{-- Input Catatan Penolakan (Muncul kalo pilih Ditolak) --}}
        <div class="form-group" id="catatanPenolakan" style="display: none;">
            <label>Catatan/Alasan Penolakan <span class="text-danger">*</span></label>
            <textarea name="alasan_penolakan" class="form-control" rows="3" 
          placeholder="Wajib isi jika status ditolak...">{{ old('alasan_penolakan', $spm->alasan_penolakan) }}</textarea>
        </div>
        @endif

        <button type="submit" class="btn btn-primary mt-3">Simpan Perubahan</button>
    </form>
</div>

{{-- SCRIPT UNTUK SHOW/HIDE CATATAN PENOLAKAN --}}
@if(Auth::user()->role == 'staff' || Auth::user()->role == 'admin')
<script>
    document.getElementById('statusSelect').addEventListener('change', function() {
        if(this.value === 'ditolak') {
            document.getElementById('catatanPenolakan').style.display = 'block';
            document.querySelector('textarea[name="alasan_penolakan"]').setAttribute('required', 'required');
        } else {
            document.getElementById('catatanPenolakan').style.display = 'none';
            document.querySelector('textarea[name="alasan_penolakan"]').removeAttribute('required');
        }
    });

    // Cek saat halaman dimuat
    window.onload = function() {
        if(document.getElementById('statusSelect').value === 'ditolak') {
             document.getElementById('catatanPenolakan').style.display = 'block';
        }
    }
</script>
@endif
@endsection