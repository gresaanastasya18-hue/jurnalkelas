<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Siswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama', 'nis', 'kelas', 'alamat'
    ];

    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }

    public function materis()
    {
        return $this->hasMany(Materi::class, 'kelas', 'kelas');
    }
}
