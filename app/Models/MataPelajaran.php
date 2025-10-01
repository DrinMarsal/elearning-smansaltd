<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'kode',
        'kelas_id',
        'guru_id',
    ];

    // Relasi ke kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    // Relasi ke guru (user)
    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    // Nanti bisa punya banyak materi
    public function materi()
    {
        return $this->hasMany(Materi::class, 'mapel_id');
    }

    // Nanti juga bisa punya banyak tugas
    public function tugas()
    {
        return $this->hasMany(Tugas::class, 'mapel_id');
    }
}
