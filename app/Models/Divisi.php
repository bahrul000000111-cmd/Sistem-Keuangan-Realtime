<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Divisi extends Model
{
    use HasFactory, SoftDeletes;

    // Nama tabel yang sesuai (opsional kalo nama model dan tabel sudah sesuai aturan Laravel)
    protected $table = 'divisis';

    // Kolom yang boleh diisi secara massal
    protected $fillable = [
        'nama_divisi',
        'deskripsi'
    ];

    // Relasi ke tabel SPM (satu divisi punya banyak SPM)
    public function spms()
    {
        return $this->hasMany(Spm::class);
    }
}