<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Asset>
 */
class AssetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $kondisi = $this->faker->randomElement(['baik', 'rusak', 'pemeliharaan', 'sudah diperbaiki']);
        $tanggalPengajuan = $this->faker->dateTimeBetween('-2 years', '-1 month');
        $tanggalPengadaan = $this->faker->dateTimeBetween($tanggalPengajuan, 'now');
        $tanggalDisetujui = $this->faker->dateTimeBetween($tanggalPengajuan, $tanggalPengadaan);

        $biayaPemeliharaan = null;
        $tanggalRusak = null;
        $tanggalMulaiPerbaikan = null;
        $tanggalSelesaiPerbaikan = null;

        if (in_array($kondisi, ['rusak', 'pemeliharaan', 'sudah diperbaiki'])) {
            $biayaPemeliharaan = $this->faker->numberBetween(50000, 5000000);
            $tanggalRusak = $this->faker->dateTimeBetween($tanggalPengadaan, 'now');
            if ($kondisi === 'pemeliharaan') {
                $tanggalMulaiPerbaikan = $this->faker->dateTimeBetween($tanggalRusak, 'now');
            } elseif ($kondisi === 'sudah diperbaiki') {
                $tanggalMulaiPerbaikan = $this->faker->dateTimeBetween($tanggalRusak, 'now');
                $tanggalSelesaiPerbaikan = $this->faker->dateTimeBetween($tanggalMulaiPerbaikan, 'now');
            }
        }

        return [
            'kode_aset' => 'AST-' . $this->faker->unique()->numberBetween(1000, 9999),
            'nama_asset' => $this->faker->randomElement([
                'Meja Kantor', 'Kursi Kantor', 'Komputer Desktop', 'Laptop', 'Printer', 'Proyektor',
                'AC Split', 'Lemari Arsip', 'Whiteboard', 'Papan Tulis', 'Lampu LED', 'Kipas Angin',
                'Mesin Fotokopi', 'Scanner', 'Router WiFi', 'Switch Network', 'UPS', 'Generator',
                'Mobil Operasional', 'Motor Operasional', 'Sepeda', 'Rak Buku', 'Sofa Ruang Tamu',
                'Televisi', 'Sound System', 'Kamera CCTV', 'Alat Kebersihan', 'Peralatan Dapur',
                'Alat Olahraga', 'Buku Referensi', 'Software Lisensi', 'Server', 'Hard Disk External',
                'Mouse dan Keyboard', 'Monitor', 'Webcam', 'Microphone', 'Speaker', 'Headset',
                'Tablet', 'Smartphone', 'Drone', 'Alat Survey', 'Teleskop', 'Mikroskop',
                'Alat Laboratorium', 'Peralatan Medis', 'Ambulance', 'Alat Pemadam Kebakaran'
            ]),
            'deskripsi' => $this->faker->sentence(10),
            'tanggal_pengajuan' => $tanggalPengajuan,
            'harga_satuan' => $this->faker->numberBetween(100000, 10000000),
            'status' => $this->faker->randomElement(['pengajuan', 'disetujui', 'ditolak']),
            'tanggal_pengadaan' => $tanggalPengadaan,
            'tanggal_disetujui' => $tanggalDisetujui,
            'kondisi' => $kondisi,
            'biaya_pemeliharaan' => $biayaPemeliharaan,
            'alasan_hapus' => $this->faker->optional(0.1)->sentence(5), // 10% chance of having alasan_hapus
            'tanggal_rusak' => $tanggalRusak,
            'tanggal_mulai_perbaikan' => $tanggalMulaiPerbaikan,
            'tanggal_selesai_perbaikan' => $tanggalSelesaiPerbaikan,
        ];
    }
}
