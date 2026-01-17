<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class JadwalPiket extends Model
{
    use HasFactory;

    protected $table = 'jadwal_piket';

    protected $fillable = [
        'hari', 'tempat', 'student_id', 'status', 'bulan', 'pekan'
    ];

    protected $casts = [
        'status' => 'string',
        'bulan'  => 'integer',
        'pekan'  => 'integer',
    ];

    protected $appends = ['status_label'];

    public const HARI_LIST = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Ahad'];
    public const STATUS_LIST = ['Belum Piket','Sudah Piket'];
    public const BULAN_LIST = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
        4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
        10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    public const PEKAN_LIST = [
        1 => 'Pekan 1', 2 => 'Pekan 2', 3 => 'Pekan 3',
        4 => 'Pekan 4', 5 => 'Pekan 5',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id')->withDefault([
            'name' => '-'
        ]);
    }

    public function scopeHari(Builder $query, string $hari): Builder
    {
        $hariFormatted = ucfirst(strtolower($hari));
        if (!in_array($hariFormatted, self::HARI_LIST)) {
            return $query->whereRaw('0=1');
        }
        return $query->where('hari', $hariFormatted);
    }

    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopeBulan(Builder $query, int $bulan): Builder
    {
        return $query->where('bulan', $bulan);
    }

    public function scopePekan(Builder $query, int $pekan): Builder
    {
        return $query->where('pekan', $pekan);
    }

    public static function hariList(): array
    {
        return self::HARI_LIST;
    }

    public static function statusList(): array
    {
        return self::STATUS_LIST;
    }

    public static function bulanList(): array
    {
        return self::BULAN_LIST;
    }

    public static function pekanList(): array
    {
        return self::PEKAN_LIST;
    }

    /** Map Carbon Indonesian day names to internal naming (uses 'Ahad' for Sunday) */
    public static function indoDayNameFromCarbon(string $carbonDayName): string
    {
        $map = [
            'Minggu' => 'Ahad',
            'Senin'  => 'Senin',
            'Selasa' => 'Selasa',
            'Rabu'   => 'Rabu',
            'Kamis'  => 'Kamis',
            'Jumat'  => 'Jumat',
            'Sabtu'  => 'Sabtu',
        ];
        return $map[$carbonDayName] ?? ucfirst(strtolower($carbonDayName));
    }

    /** Compute week range (pekan) within a month: Pekan 1=1-7, 2=8-14, 3=15-21, 4=22-end, 5=overflow if exists) */
    public static function weekRange(int $year, int $bulan, int $pekan): array
    {
        $bulan = max(1, min(12, $bulan));
        $pekan = max(1, min(5, $pekan));
        $daysInMonth = (int) date('t', strtotime(sprintf('%04d-%02d-01', $year, $bulan)));
        $startDay = ($pekan - 1) * 7 + 1;
        if ($startDay > $daysInMonth) {
            $startDay = $daysInMonth;
        }
        $endDay = min($pekan * 7, $daysInMonth);
        $start = new \DateTime(sprintf('%04d-%02d-%02d', $year, $bulan, $startDay));
        $end   = new \DateTime(sprintf('%04d-%02d-%02d', $year, $bulan, $endDay));
        return [ 'start' => $start, 'end' => $end ];
    }

    public static function byPeriode(int $bulan, int $pekan): Builder
    {
        return self::with('student')
            ->bulan($bulan)
            ->pekan($pekan)
            ->orderByRaw("FIELD(hari, '" . implode("','", self::HARI_LIST) . "')");
    }

    public static function resetPeriode(int $bulan, int $pekan): void
    {
        self::bulan($bulan)->pekan($pekan)->delete();
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->status;
    }

    public function getHariFormattedAttribute(): string
    {
        return ucfirst(strtolower($this->hari ?? '-'));
    }

    public function getBulanNamaAttribute(): string
    {
        return self::BULAN_LIST[$this->bulan] ?? '-';
    }

    public function getPekanNamaAttribute(): string
    {
        return self::PEKAN_LIST[$this->pekan] ?? '-';
    }

    public function toggleStatus(): void
    {
        if (!in_array($this->status, self::STATUS_LIST)) {
            $this->status = 'Belum Piket';
        } else {
            $this->status = $this->status === 'Belum Piket' ? 'Sudah Piket' : 'Belum Piket';
        }
        $this->save();
    }
}
