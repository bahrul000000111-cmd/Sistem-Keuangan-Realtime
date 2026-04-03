<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UraianBelanja extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'uraian_belanjars';

    protected $fillable = [
        'spm_id',
        'nama_barang',
        'jumlah',
        'harga_satuan',
        'total_harga',
        'keterangan'
    ];

    // Relasi ke tabel SPM (satu uraian belanja punya satu SPM)
    public function spm()
    {
        return $this->belongsTo(Spm::class);
    }
}