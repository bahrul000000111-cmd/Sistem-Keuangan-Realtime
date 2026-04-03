<?php

namespace App\Http\Controllers;

use App\Models\Spm;
use App\Models\Divisi;
use App\Models\SpmDetail;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class SpmController extends BaseController
{
    // Cuma bisa akses kalo udah login
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Tampil semua data SPM
    public function index()
    {
        // Tandai semua sebagai sudah dibaca
        Spm::where('user_id', Auth::id())->update(['is_read' => true]);

        $spms = Spm::with('divisi')
                    ->where('user_id', Auth::id())
                    ->orderBy('created_at', 'desc')
                    ->get();
        return view('spm.index', compact('spms'));
    }

    // Form tambah SPM baru
    public function create()
    {
        //Ambil semua divisi buat pilihan di form tambah SPM
        $divisis = Divisi::orderBy('urutan', 'asc')->get();
        return view('spm.create', compact('divisis'));
    }

    // Simpan data SPM baru
    public function store(Request $request)
    {
        // Validasi
        $request->validate([
            'nomor_spm' => 'required',
            'divisi_id' => 'required',
            'tanggal_spm' => 'required',
            'total_nilai' => 'required',
            'file_pendukung' => 'nullable|mimes:pdf|max:50000' // Max 50MB
        ]);

        // Simpan SPM Utama
        $spm = new Spm();
        $spm->user_id = Auth::id();
        $spm->nomor_spm = $request->nomor_spm;
        $spm->divisi_id = $request->divisi_id;
        $spm->tanggal_spm = $request->tanggal_spm;
        $spm->total_nilai = $request->total_nilai;

        // PROSES UPLOAD FILE
        if($request->hasFile('file_pendukung')){
            $file = $request->file('file_pendukung');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('dokumen'), $nama_file);
            $spm->file_pendukung = $nama_file;
        }

        $spm->save();

        // Simpan Detail Uraian
        if(!empty($request->item)){
            foreach($request->item as $key => $item){
                $detail = new SpmDetail();
                $detail->spm_id = $spm->id;
                $detail->item = $item;
                $detail->nominal = $request->nominal[$key];
                $detail->save();
            }
        }

        return redirect()->route('spm.index')->with('success', 'SPM berhasil dibuat!');
    }

    // Tampil detail SPM
    public function show($id)
    {
        // Ambil data SPM beserta relasinya (Divisi, User, dan Detail Item)
        $spm = Spm::with(['divisi', 'user', 'details'])->findOrFail($id);

        return view('spm.show', compact('spm'));
    }

    // Form edit SPM
    public function edit($id)
    {
        $spm = Spm::findOrFail($id);
        $divisis = Divisi::all();
        return view('spm.edit', compact('spm', 'divisis'));
    }

    // Update data SPM
    public function update(Request $request, $id)
    {
        // Validasi
        $request->validate([
            'nomor_spm' => 'required',
            'divisi_id' => 'required',
            'tanggal_spm' => 'required',
            'status' => 'required',
            'alasan_penolakan' => 'nullable'
        ]);

        // Cari data
        $spm = Spm::findOrFail($id);
        
        // Update data utama
        $spm->nomor_spm = $request->nomor_spm;
        $spm->divisi_id = $request->divisi_id;
        $spm->tanggal_spm = $request->tanggal_spm;
        $spm->keterangan = $request->keterangan;
        $spm->status = $request->status;
        $spm->alasan_penolakan = $request->alasan_penolakan;

        // Catat siapa yang ngedit (Staff/Admin)
        if(Auth::user()->role == 'staff' || Auth::user()->role == 'admin'){
            $spm->staff_id = Auth::id();
            
            // KALAU STATUS BERUBAH, TANDAI BELUM DIBACA USER
            if($spm->isDirty('status')){
                $spm->is_read = false; 
            }
        }

        $spm->save();

        // KEMBALI DENGAN PESAN
        return redirect()->route('spm.kelola')->with('success', 'Data SPM berhasil diupdate!');
    }

    // Hapus SPM
    public function destroy($id)
    {
        $spm = Spm::findOrFail($id);
        $spm->delete();
        return redirect()->route('spm.index')->with('success', 'SPM berhasil dihapus!');
    }

    // Restore data SPM yang sudah dihapus (soft delete)
    public function restore($id)
    {
        $spm = Spm::withTrashed()->findOrFail($id); // Ambil data termasuk yang sudah dihapus
        $spm->restore();
        
        return redirect()->route('spm.index')->with('success', 'SPM berhasil dikembalikan!');
    }

    // Tampilin daftar SPM yang sudah dihapus
    public function trashed()
    {
        // Ambil data SPM yang sudah dihapus, relasi divisi tetap jalan
        $spms = Spm::onlyTrashed()
                    ->with('divisi')
                    ->get();
        return view('spm.trashed', compact('spms'));
    }

    // Hapus permanen data SPM
    public function forceDelete($id)
    {
        $spm = Spm::withTrashed()->findOrFail($id);
        $spm->forceDelete();
        
        return redirect()->route('spm.trashed')->with('success', 'SPM berhasil dihapus permanen!');
    }

    // Di SpmController.php
    public function allSpm()
    {
        // Cuma admin yang bisa lihat semua SPM
        if(Auth::user()->role != 'admin'){ // Asumsi ada kolom role di tabel users
            return redirect()->route('spm.index')->with('error', 'Kamu tidak punya akses!');
        }

        $spms = Spm::with('divisi', 'user')->orderBy('created_at', 'desc')->get();
        return view('spm.all-spm', compact('spms'));
    }

    // Halaman khusus user melihat status SPM yang mereka upload
    public function mySpm()
    {
        // Ambil data SPM yang diupload oleh user yang sedang login
        $spms = Spm::with('divisi')
                    ->where('user_id', Auth::id()) // Pastikan ada kolom user_id di tabel spms
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('spm.my-spm', compact('spms'));
    }

   public function kelola(Request $request)
    {
        // AMBIL DATA UNTUK DROPDOWN FILTER
        $divisis = \App\Models\Divisi::all();
        $users = \App\Models\User::where('role', 'user')->get();
        $staffs = \App\Models\User::whereIn('role', ['staff', 'admin'])->get();

        // QUERY DATA SPM DENGAN FILTER
        $query = \App\Models\Spm::with(['divisi', 'user', 'staff']);

        // FILTER DIVISI
        if($request->has('divisi') && $request->divisi != ''){
            $query->where('divisi_id', $request->divisi);
        }

        // FILTER TANGGAL
        if($request->has('tanggal') && $request->tanggal != ''){
            $query->whereDate('tanggal_spm', $request->tanggal);
        }

        // FILTER STATUS
        if($request->has('status') && $request->status != ''){
            $query->where('status', $request->status);
        }

        // FILTER PENGUPLOAD
        if($request->has('pengupload') && $request->pengupload != ''){
            $query->where('user_id', $request->pengupload);
        }

        // FILTER DIPERIKSA OLEH
        if($request->has('pemeriksa') && $request->pemeriksa != ''){
            $query->where('staff_id', $request->pemeriksa);
        }

        // AMBIL DATANYA
        $spms = $query->get();

        // KIRIM SEMUA KE VIEW
        return view('spm.kelola', compact('spms', 'divisis', 'users', 'staffs'));
    }

}