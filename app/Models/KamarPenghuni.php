<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KamarPenghuni extends Model
{
    use HasFactory;

    protected $table = 'kamar_penghuni';

    protected $fillable = [
        'nama_kamar',
        'kapasitas',
        'periode_start',
        'periode_end',
        'student_id',
        'status_santri',
        'status_jabatan',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function scopePeriode($query, $start, $end)
    {
        return $query->where('periode_start', $start)->where('periode_end', $end);
    }

    public static function getUniqueKamars($periode_start, $periode_end)
    {
        return self::periode($periode_start, $periode_end)
            ->select('nama_kamar', 'kapasitas')
            ->distinct()
            ->get();
    }

    public static function getPenghuniByKamar($nama_kamar, $periode_start, $periode_end)
    {
        return self::periode($periode_start, $periode_end)
            ->where('nama_kamar', $nama_kamar)
            ->with('student')
            ->get();
    }
}
