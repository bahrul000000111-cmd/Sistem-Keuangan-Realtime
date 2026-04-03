@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Surat Perintah Membayar (SPM)</h1>
    <a href="{{ route('spm.index') }}" class="btn btn-secondary mb-3">Kembali</a>

    <form action="{{ route('spm.store') }}" method="POST">
        @csrf

        <div class="form-group row">
            <label class="col-sm-2 col-form-label">Dibuat Oleh</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" value="{{ Auth::user()->name }}" readonly>
            </div>
        </div>

        <div class="form-group">
            <label>Nomor SPM</label>
            <input type="text" name="nomor_spm" class="form-control" value="{{ old('nomor_spm') }}" required>
            @error('nomor_spm')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Divisi</label>
            <select name="divisi_id" class="form-control" required>
                <option value="">-- Pilih Divisi --</option>
                @foreach($divisis as $divisi)
                    <option value="{{ $divisi->id }}" {{ old('divisi_id') == $divisi->id ? 'selected' : '' }}>
                        {{ $divisi->nama_divisi }}
                    </option>
                @endforeach
            </select>
            @error('divisi_id')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Tanggal SPM</label>
            <input type="date" name="tanggal_spm" class="form-control" value="{{ old('tanggal_spm') }}" required>
            @error('tanggal_spm')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Upload File Pendukung (PDF)</label>
            <input type="file" name="file_pendukung" class="form-control" accept=".pdf">
            <small class="text-muted">*Hanya file PDF yang diizinkan</small>
            @error('file_pendukung')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        {{-- BAGIAN URAIAN BELANJA DINAMIS --}}
        <div class="form-group">
            <label>Uraian Belanja</label>
            <table class="table table-bordered" id="dynamicTable">
                <thead>
                    <tr>
                        <th>Item Belanja</th>
                        <th>Nominal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <input type="text" name="item[]" placeholder="Masukkan nama item" class="form-control" required />
                        </td>
                        <td>
                            <input type="number" name="nominal[]" placeholder="0" class="form-control nominal" required />
                        </td>
                        <td>
                            <button type="button" class="btn btn-success add-row">Tambah</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="form-group">
            <label>Total Keseluruhan</label>
            <input type="text" id="totalDisplay" class="form-control" value="Rp 0" readonly>
            <input type="hidden" name="total_nilai" id="totalHidden" value="0">
        </div>

        <button type="submit" class="btn btn-primary">Simpan SPM</button>
    </form>
</div>
@endsection

{{-- SCRIPT JAVASCRIPT --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript">
    var i = 0;
    $(document).ready(function(){
        
        // Tambah baris baru
        $(".add-row").click(function(){
            i++;
            $("#dynamicTable").append('<tr><td><input type="text" name="item[]" placeholder="Masukkan nama item" class="form-control" required /></td><td><input type="number" name="nominal[]" placeholder="0" class="form-control nominal" required /></td><td><button type="button" class="btn btn-danger remove-row">Hapus</button></td></tr>');
        });

        // Hapus baris
        $(document).on('click', '.remove-row', function(){
            $(this).closest('tr').remove();
            hitungTotal(); // Hitung ulang setelah hapus
        });

        // Hitung total saat nominal diisi
        $(document).on('input', '.nominal', function(){
            hitungTotal();
        });

        // Fungsi hitung total
        function hitungTotal() {
            let total = 0;
            $('.nominal').each(function(){
                let nilai = $(this).val() ? parseInt($(this).val()) : 0;
                total += nilai;
            });

            // Tampilkan format rupiah
            $('#totalDisplay').val('Rp ' + formatRupiah(total.toString()));
            $('#totalHidden').val(total); // Simpan angka asli buat database
        }

        // Fungsi format rupiah
        function formatRupiah(angka){
            var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split    = number_string.split(','),
            sisa     = split[0].length % 3,
            rupiah     = split[0].substr(0, sisa),
            ribuan     = split[0].substr(sisa).match(/\d{3}/gi);
            
            if(ribuan){
                separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }
            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return rupiah;
        }
    });
</script>