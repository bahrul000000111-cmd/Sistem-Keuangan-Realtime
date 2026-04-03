@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Surat Perintah Membayar (SPM)</h1>
    <a href="{{ url()->previous() }}" class="btn btn-secondary mb-3">Kembali</a>

    <div class="card">
        <div class="card-body">
            {{-- DATA UTAMA --}}
            <div class="row mb-3">
                <div class="col-md-3"><strong>Dibuat Oleh:</strong></div>
                <div class="col-md-9">{{ $spm->user->name }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3"><strong>Nomor SPM:</strong></div>
                <div class="col-md-9">{{ $spm->nomor_spm }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3"><strong>Divisi:</strong></div>
                <div class="col-md-9">{{ $spm->divisi->nama_divisi }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3"><strong>Tanggal:</strong></div>
                <div class="col-md-9">{{ date('d-m-Y', strtotime($spm->tanggal_spm)) }}</div>
            </div>

            {{-- FILE PDF --}}
            <div class="row mb-3">
                <div class="col-md-3"><strong>File Pendukung:</strong></div>
                <div class="col-md-9">
                    @if($spm->file_pendukung)
                        <a href="{{ asset('dokumen/'.$spm->file_pendukung) }}" target="_blank" class="btn btn-sm btn-info">
                            <i class="fas fa-file-pdf"></i> Lihat PDF
                        </a>
                    @else
                        <span class="text-muted">- Tidak ada file -</span>
                    @endif
                </div>
            </div>

            <hr>

            {{-- TABEL URAIAN BELANJA --}}
            <h5>Uraian Belanja</h5>
            <tbody>
                @if($spm->details && $spm->details->count() > 0)
                    @foreach($spm->details as $key => $detail)
                    <tr>
                        <td>{{ $key+1 }}</td>
                        <td>{{ $detail->item }}</td>
                        <td>Rp {{ number_format($detail->nominal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="3" class="text-center">
                            <em>- Belum ada rincian belanja -</em>
                    </tr>
                @endif
            </tbody>

            {{-- STATUS & CATATAN --}}
            <div class="mt-4">
                <strong>Status:</strong>
                @if($spm->status == 'draft')
                    <span class="badge bg-secondary">Draft</span>
                @elseif($spm->status == 'pending')
                    <span class="badge bg-warning">Pending</span>
                @elseif($spm->status == 'disetujui')
                    <span class="badge bg-success">Disetujui</span>
                @elseif($spm->status == 'ditolak')
                    <span class="badge bg-danger">Ditolak</span>
                @endif

                @if($spm->alasan_penolakan)
                    <br><small class="text-danger"><strong>Catatan:</strong> {{ $spm->alasan_penolakan }}</small>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection