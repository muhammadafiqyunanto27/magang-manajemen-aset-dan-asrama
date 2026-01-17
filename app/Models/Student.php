<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    /**
     * Nama tabel
     */
    protected $table = 'students';

    /**
     * Kolom yang bisa diisi (mass assignment)
     */
    protected $fillable = [
        'nisn',
        'name',
        'address',
        'birth_place',
        'birth_date',
        'kelas',
        'asal_daerah',
        'status_santri',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    /**
     * Relasi ke Jadwal Piket (satu student bisa punya banyak jadwal)
     */
    public function jadwalPiket()
    {
        return $this->hasMany(JadwalPiket::class, 'student_id');
    }

    /**
     * Relasi ke Kamar Penghuni
     */
    public function kamarPenghuni()
    {
        return $this->hasMany(KamarPenghuni::class, 'student_id');
    }



    /**
     * Accessor: format name jadi huruf kapital awal
     */
    public function getNameFormattedAttribute(): string
    {
        return ucwords(strtolower($this->name));
    }



    /**
     * Static list kelas (opsional, untuk dropdown di form)
     */
    public static function kelasList(): array
    {
        return ['X', 'XI', 'XII'];
    }

    /**
     * Static list asrama (opsional, untuk dropdown di form)
     */
    public static function asramaList(): array
    {
        return ['A', 'B', 'C', 'D'];
    }
}
