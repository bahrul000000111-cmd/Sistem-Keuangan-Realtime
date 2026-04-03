<style>
    .container {
        max-width: 98% !important;
    }
    
    /* Mempertegas semua garis border tabel */
    .table-custom {
        border: 1px solid #000 !important; /* Border luar tabel */
    }

    .table-custom th, 
    .table-custom td {
        padding: 12px 15px !important;
        vertical-align: middle;
        font-size: 13px;
        /* Menampilkan border di setiap sisi sel */
        border: 1px solid #dee2e6 !important; 
    }

    /* Mempertegas border pada bagian header */
    .table-custom thead th {
        border-bottom: 2px solid #dee2e6 !important;
        background-color: #f8f9fa;
    }

    .form-control-sm {
        font-size: 12px !important;
        padding: 4px 8px !important;
        width: 100% !important;
        min-width: 80px;
    }

    .btn-group-action {
        display: flex;
        gap: 5px;
        justify-content: center;
    }
</style>

@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Kelola Semua SPM</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('spm.kelola') }}" method="GET">
        <div class="table-responsive shadow-sm">
            {{-- Pastikan class table-bordered tetap ada --}}
            <table class="table table-bordered table-hover table-custom bg-white">
                <thead>
                    {{-- BARIS PERTAMA --}}
                    <tr>
                        <th rowspan="2" style="text-align: center; vertical-align: middle; width: 50px;">No</th>
                        <th>Nomor SPM</th>
                        <th>Divisi</th>
                        <th>Tanggal</th>
                        <th>Total Nilai</th>
                        <th>Status</th>
                        <th rowspan="2" style="text-align: center; vertical-align: middle;">Aksi</th>
                        <th>Pengupload</th>
                        <th>Diperiksa Oleh</th>
                    </tr>

                    {{-- BARIS KEDUA: FILTER --}}
                    <tr>
                        <th>
                            <input type="text" name="nomor" class="form-control form-control-sm" placeholder="Cari" value="{{ request('nomor') }}">
                        </th>
                        <th>
                            <select name="divisi" class="form-control form-control-sm" onchange="this.form.submit()">
                                <option value="">Semua</option>
                                @foreach($divisis as $divisi)
                                    <option value="{{ $divisi->id }}" {{ request('divisi') == $divisi->id ? 'selected' : '' }}>
                                        {{ $divisi->nama_divisi }}
                                    </option>
                                @endforeach
                            </select>
                        </th>
                        <th>
                            <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ request('tanggal') }}">
                        </th>
                        <th>
                            <div class="d-flex gap-1">
                                <input type="number" name="min" class="form-control form-control-sm" placeholder="Min" value="{{ request('min') }}">
                                <input type="number" name="max" class="form-control form-control-sm" placeholder="Max" value="{{ request('max') }}">
                            </div>
                        </th>
                        <th>
                            <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                                <option value="">Semua</option>
                                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </th>
                        <th>
                            <select name="pengupload" class="form-control form-control-sm" onchange="this.form.submit()">
                                <option value="">Semua</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ request('pengupload') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </th>
                        <th>
                            <select name="pemeriksa" class="form-control form-control-sm" onchange="this.form.submit()">
                                <option value="">Semua</option>
                                @foreach($staffs as $staff)
                                    <option value="{{ $staff->id }}" {{ request('pemeriksa') == $staff->id ? 'selected' : '' }}>
                                        {{ $staff->name }}
                                    </option>
                                @endforeach
                            </select>
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($spms as $key => $spm)
                    <tr>
                        <td class="text-center">{{ $key+1 }}</td>
                        <td>{{ $spm->nomor_spm }}</td>
                        <td>{{ $spm->divisi->nama_divisi }}</td>
                        <td>{{ date('d-m-Y', strtotime($spm->tanggal_spm)) }}</td>
                        <td class="fw-bold">Rp {{ number_format($spm->total_nilai, 0, ',', '.') }}</td>
                        <td>
                            @if($spm->status == 'draft')
                                <span class="badge bg-secondary">Draft</span>
                            @elseif($spm->status == 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif($spm->status == 'disetujui')
                                <span class="badge bg-success">Disetujui</span>
                            @elseif($spm->status == 'ditolak')
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group-action">
                                <a href="{{ route('spm.show', $spm->id) }}" class="btn btn-sm btn-info text-white">Lihat</a>
                                <a href="{{ route('spm.edit', $spm->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('spm.destroy', $spm->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                        <td>{{ $spm->user->name ?? 'User' }}</td>
                        <td>
                            @if($spm->staff)
                                {{ $spm->staff->name }}
                            @else
                                <em class="text-muted small">- Belum Diperiksa -</em>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="button-area mt-3 d-flex justify-content-end gap-2">
            <button type="submit" class="btn btn-primary">Cari Data</button>
            <a href="{{ route('spm.kelola') }}" class="btn btn-secondary">Reset Filter</a>
        </div>
    </form>
</div>
@endsection