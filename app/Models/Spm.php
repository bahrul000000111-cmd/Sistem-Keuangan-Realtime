<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Spm extends Model
{
    use HasFactory, SoftDeletes;

    // Nama tabel sesuai dengan aturan Laravel
    protected $table = 'spms';

    // Kolom yang boleh diisi secara massal
    protected $fillable = [
        'nomor_spm', 
        'divisi_id', 
        'tanggal_spm', 
        'total_nilai', 
        'status',
        'keterangan',
        'user_id',
        'alasan_penolakan',
        'staf_id',
        'file_pendukung',
        'is_read'
    ];
    
    protected $attributes = [
        'status'=>'draf',
    ];

    protected $dates = ['tanggal_spm'];
    protected $casts = [
        'tanggal_spm' => 'datetime:d-m-Y',
        'status' => 'string',
        'user_id' => 'integer',
    ];

    public static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->user_id = Auth::id();
            $model->status = 'draft'; 
        });
    }


    // Relasi ke tabel Divisi (satu SPM milik satu Divisi)
    public function divisi()
    {
        return $this->belongsTo(Divisi::class, 'divisi_id');
    }

    // Relasi ke tabel Uraian Belanja (satu SPM punya banyak uraian)
    public function uraianBelanjars()
    {
        return $this->hasMany(UraianBelanja::class);
    }

    // Relasi ke User Pembuat
    public function user()
    {
       return $this->belongsTo(User::class);
    }

   // Relasi ke Staff/Admin yang Verifikasi
    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function details()
    {
        return $this->hasMany(\App\Models\SpmDetail::class);
    }


}