<?php

namespace App\Models;

// import model Role
use App\Models\Role;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use Notifiable, SoftDeletes;

    // Tambahin kolom role_id ke fillable
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'divisi_id' // Bisa tambahin kalo user terikat sama divisi tertentu
    ];

    // Relasi ke tabel Role (satu user punya satu role)
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // Relasi ke tabel Divisi (opsional, kalo user ada di divisi tertentu)
    public function divisi()
    {
        return $this->belongsTo(Divisi::class);
    }
}