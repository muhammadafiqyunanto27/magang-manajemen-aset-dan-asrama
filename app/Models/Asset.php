<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Asset extends Model
{
    use SoftDeletes, HasFactory;
    protected $fillable = [
        'kode_aset',
        'nama_asset',
        'deskripsi',
        'tanggal_pengajuan',
        'harga_satuan',
        'status',
        'tanggal_pengadaan',
        'tanggal_disetujui',
        'kondisi',
        'biaya_pemeliharaan',
        'jumlah_perbaikan',
        'deskripsi_kerusakan',
        'deskripsi_pemeliharaan',
        'tindakan',
        'keterangan',
        'alasan_hapus',
        'tanggal_rusak',
        'tanggal_mulai_perbaikan',
        'tanggal_selesai_perbaikan',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'date',
        'tanggal_pengadaan' => 'date',
        'tanggal_disetujui' => 'datetime',
        'harga_satuan' => 'decimal:2',
        'biaya_pemeliharaan' => 'decimal:2',
        'tanggal_rusak' => 'datetime',
        'tanggal_mulai_perbaikan' => 'datetime',
        'tanggal_selesai_perbaikan' => 'datetime',
    ];
}
