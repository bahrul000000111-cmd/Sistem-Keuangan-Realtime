<?php

namespace App\Http\Controllers;

use App\Models\Spm;
use App\Models\Divisi;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil data total per Divisi
        $dataDivisi = Spm::join('divisis', 'spms.divisi_id', '=', 'divisis.id')
                        ->select(
                            'divisis.nama_divisi',
                            DB::raw('SUM(spms.total_nilai) as total')
                        )
                        ->where('spms.status', 'disetujui') // Hanya yang disetujui
                        ->groupBy('divisis.id', 'divisis.nama_divisi') // Tambah id biar aman
                        ->get();

        $labels = $dataDivisi->pluck('nama_divisi');
        $values = $dataDivisi->pluck('total');

        // Buat data ringkasan
        $total_spm = Spm::count();
        $disetujui = Spm::where('status','disetujui')->count();
        $pending = Spm::where('status','pending')->count();
        $ditolak = Spm::where('status','ditolak')->count();

        return view('dashboard.index', compact('labels', 'values', 'total_spm', 'disetujui', 'pending', 'ditolak'));
    }
}