<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'roles';

    protected $fillable = [
        'nama_role',
        'hak_akses'
    ];

    // Relasi ke tabel User (satu role punya banyak user)
    public function users()
    {
        return $this->hasMany(User::class);
    }
}