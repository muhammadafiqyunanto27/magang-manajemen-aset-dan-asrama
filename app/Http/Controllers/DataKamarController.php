<?php

namespace App\Http\Controllers;

use App\Models\KamarPenghuni;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Barryvdh\DomPDF\Facade\Pdf;

class DataKamarController extends Controller
{
    /**
     * Tampilkan halaman data kamar dan penghuni dengan filter periode
     */
    public function index(Request $request)
    {
        $periode_start = $request->input('periode_start', date('Y'));
        $periode_end = $request->input('periode_end', date('Y') + 1);
        $q = trim((string) $request->input('q', ''));

        // Base query for current periode
        $baseQuery = KamarPenghuni::periode($periode_start, $periode_end);

        if ($q !== '') {
            // Collect room names by nama_kamar or student name match
            $byKamar = (clone $baseQuery)
                ->where('nama_kamar', 'like', "%{$q}%")
                ->pluck('nama_kamar');

            $byStudent = (clone $baseQuery)
                ->whereHas('student', function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%");
                })
                ->pluck('nama_kamar');

            $roomNames = $byKamar->merge($byStudent)->unique()->values();

            $kamars = (clone $baseQuery)
                ->whereIn('nama_kamar', $roomNames)
                ->select('nama_kamar', 'kapasitas')
                ->distinct()
                ->get();
        } else {
            $kamars = KamarPenghuni::getUniqueKamars($periode_start, $periode_end);
        }
        $students = Student::all();

        $data = compact('kamars', 'students', 'periode_start', 'periode_end', 'q');
        $data['santri'] = $students;

        return view('admin.data-kamar', $data);
    }

    /**
     * Reset data kamar dan penghuni untuk periode tertentu
     */
    public function reset(Request $request)
    {
        $validated = $request->validate([
            'periode_start' => 'required|integer|min:2000|max:2100',
            'periode_end' => 'required|integer|min:2000|max:2100|gte:periode_start',
        ]);

        $periode_start = $validated['periode_start'];
        $periode_end = $validated['periode_end'];

        // Delete only records for the specified periode
        $deleted = KamarPenghuni::periode($periode_start, $periode_end)->delete();

        return redirect()->route('admin.data-kamar.index', ['periode_start' => $periode_start, 'periode_end' => $periode_end])
            ->with('success', '✅ Data kamar dan penghuni berhasil direset untuk periode ' . $periode_start . ' - ' . $periode_end . '. (' . intval($deleted) . ' records removed)');
    }

    /**
     * Simpan data kamar dan anggota baru dari modal input
     */
    public function store(Request $request)
    {
        $request->validate([
            'periode_start' => 'required|integer|min:2000|max:2100',
            'periode_end' => 'required|integer|min:2000|max:2100|gte:periode_start',
            'jumlah_kamar' => 'required|integer|min:1',
            'jumlah_anggota_per_kamar' => 'required|integer|min:1',
            'nama_kamar' => 'required|array',
            'nama_kamar.*' => 'required|string|max:255',
            'anggota' => 'required|array',
            'anggota.*' => 'array',
            'anggota.*.*' => 'exists:students,id',
            'anggota_status' => 'sometimes|array',
            'anggota_status.*' => 'sometimes|array',
            'anggota_status.*.*' => 'sometimes|in:anggota,ketua,wakil',
        ]);

        $periode_start = $request->input('periode_start');
        $periode_end = $request->input('periode_end');
        $jumlah_kamar = $request->input('jumlah_kamar');
        $jumlah_anggota_per_kamar = $request->input('jumlah_anggota_per_kamar');
        $nama_kamar = $request->input('nama_kamar');
        $anggota = $request->input('anggota');
        $anggota_status = $request->input('anggota_status', []);

        DB::transaction(function () use ($periode_start, $periode_end, $jumlah_kamar, $jumlah_anggota_per_kamar, $nama_kamar, $anggota, $anggota_status) {
            // Simpan kamar dan anggota (append ke data yang sudah ada untuk periode ini)
            // NOTE: sebelumnya kita menghapus seluruh data periode di sini; itu menyebabkan data lama hilang.
            for ($i = 0; $i < $jumlah_kamar; $i++) {
                if (isset($anggota[$i])) {
                    foreach ($anggota[$i] as $idx => $student_id) {
                        // Hindari membuat duplikat: jika kombinasi kamar+periode+student sudah ada, skip
                        $exists = KamarPenghuni::where('nama_kamar', $nama_kamar[$i])
                                    ->where('periode_start', $periode_start)
                                    ->where('periode_end', $periode_end)
                                    ->where('student_id', $student_id)
                                    ->exists();
                        if ($exists) continue;

                        $status = 'anggota';
                        if (isset($anggota_status[$i]) && isset($anggota_status[$i][$idx]) && in_array($anggota_status[$i][$idx], ['anggota','ketua','wakil'])) {
                            $status = $anggota_status[$i][$idx];
                        }

                        // build payload and include status_jabatan only if the column exists
                        $payload = [
                            'nama_kamar' => $nama_kamar[$i],
                            'kapasitas' => $jumlah_anggota_per_kamar,
                            'periode_start' => $periode_start,
                            'periode_end' => $periode_end,
                            'student_id' => $student_id,
                        ];
                        if (Schema::hasColumn('kamar_penghuni', 'status_jabatan')) {
                            $payload['status_jabatan'] = $status;
                        }

                        KamarPenghuni::create($payload);
                    }
                }
            }
        });

        return redirect()->route('admin.data-kamar.index', ['periode_start' => $periode_start, 'periode_end' => $periode_end])
            ->with('success', '✅ Data kamar dan penghuni berhasil disimpan.');
    }

    /**
     * Hapus penghuni dari kamar
     */
    public function destroyPenghuni(Request $request)
    {
        $request->validate([
            'kamar_penghuni_id' => 'required|exists:kamar_penghuni,id',
        ]);

        $kamarPenghuni = KamarPenghuni::findOrFail($request->kamar_penghuni_id);
        $kamarPenghuni->delete();

        return redirect()->back()->with('success', '✅ Penghuni berhasil dihapus dari kamar.');
    }

    /**
     * Hapus seluruh kamar dan penghuninya
     */
    public function destroyKamar(Request $request)
    {
        $request->validate([
            'nama_kamar' => 'required|string',
            'periode_start' => 'required|integer',
            'periode_end' => 'required|integer',
        ]);

        $nama_kamar = $request->input('nama_kamar');
        $periode_start = $request->input('periode_start');
        $periode_end = $request->input('periode_end');

        KamarPenghuni::where('nama_kamar', $nama_kamar)
            ->periode($periode_start, $periode_end)
            ->delete();

        return redirect()->back()->with('success', '✅ Kamar ' . $nama_kamar . ' berhasil dihapus.');
    }

    /**
     * Update data kamar dan penghuni
     */
    public function update(Request $request)
    {
        $request->validate([
            'nama_kamar_lama' => 'required|string',
            'nama_kamar_baru' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1',
            'periode_start' => 'required|integer|min:2000|max:2100',
            'periode_end' => 'required|integer|min:2000|max:2100|gte:periode_start',
            'anggota' => 'array',
            'anggota.*' => 'exists:students,id',
            'anggota_status' => 'sometimes|array',
            'anggota_status.*' => 'sometimes|in:anggota,ketua,wakil',
        ]);

        $nama_kamar_lama = $request->input('nama_kamar_lama');
        $nama_kamar_baru = $request->input('nama_kamar_baru');
        $kapasitas = $request->input('kapasitas');
        $periode_start = $request->input('periode_start');
        $periode_end = $request->input('periode_end');
        $anggota = $request->input('anggota', []);
        $anggota_status = $request->input('anggota_status', []);

        DB::transaction(function () use ($nama_kamar_lama, $nama_kamar_baru, $kapasitas, $periode_start, $periode_end, $anggota, $anggota_status) {
            // Ambil penghuni lama kamar ini (sebelum perubahan)
            $oldPenghuniRecords = KamarPenghuni::where('nama_kamar', $nama_kamar_lama)
                ->periode($periode_start, $periode_end)
                ->get();
            $oldIds = $oldPenghuniRecords->pluck('student_id')->values()->all();

            // Cari penghuni yang dipilih di form namun saat ini berada di kamar lain (incoming)
            $incomingRecords = KamarPenghuni::whereIn('student_id', array_values($anggota))
                ->periode($periode_start, $periode_end)
                ->where('nama_kamar', '!=', $nama_kamar_lama)
                ->get()
                ->keyBy('student_id')
                ->all();

            // Lakukan swap sederhana: pasangan satu-per-satu antara penghuni lama di kamar ini
            // dengan penghuni yang dipindahkan dari kamar lain (jika ada).
            // Algoritma: untuk setiap oldId, jika ada incoming record yang belum diproses,
            // update record incoming tersebut untuk menyimpan oldId di kamar asalnya.
            $incomingQueue = array_values($incomingRecords);
            foreach ($oldIds as $oldIndex => $oldId) {
                if (count($incomingQueue) === 0) break;
                $inc = array_shift($incomingQueue);
                try {
                    // update the incoming record (in other room) to receive the old occupant
                    KamarPenghuni::where('id', $inc->id)->update([
                        'student_id' => $oldId,
                    ]);
                } catch (\Exception $e) {
                    // ignore individual update failures; continue
                }
            }

            // Hapus data lama untuk kamar ini (kita akan memasukkan ulang berdasarkan input)
            KamarPenghuni::where('nama_kamar', $nama_kamar_lama)
                ->periode($periode_start, $periode_end)
                ->delete();

            // Simpan data baru untuk kamar ini (hindari duplikat jika record sudah ada karena swap)
            foreach ($anggota as $idx => $student_id) {
                if (empty($student_id)) continue;
                $exists = KamarPenghuni::where('nama_kamar', $nama_kamar_baru)
                            ->where('periode_start', $periode_start)
                            ->where('periode_end', $periode_end)
                            ->where('student_id', $student_id)
                            ->exists();
                if ($exists) continue;

                $status = 'anggota';
                if (isset($anggota_status[$idx]) && in_array($anggota_status[$idx], ['anggota','ketua','wakil'])) {
                    $status = $anggota_status[$idx];
                }

                $payload = [
                    'nama_kamar' => $nama_kamar_baru,
                    'kapasitas' => $kapasitas,
                    'periode_start' => $periode_start,
                    'periode_end' => $periode_end,
                    'student_id' => $student_id,
                ];
                if (Schema::hasColumn('kamar_penghuni', 'status_jabatan')) {
                    $payload['status_jabatan'] = $status;
                }

                KamarPenghuni::create($payload);
            }
        });

        return redirect()->route('admin.data-kamar.index', ['periode_start' => $periode_start, 'periode_end' => $periode_end])
            ->with('success', '✅ Data kamar ' . $nama_kamar_baru . ' berhasil diupdate.');
    }

    /**
     * Get data kamar untuk edit (JSON response)
     */
    public function getKamarData(Request $request)
    {
        $nama_kamar = $request->input('nama_kamar');
        $periode_start = $request->input('periode_start');
        $periode_end = $request->input('periode_end');

        $kamarData = KamarPenghuni::where('nama_kamar', $nama_kamar)
            ->periode($periode_start, $periode_end)
            ->first();

        if (!$kamarData) {
            return response()->json(['error' => 'Kamar tidak ditemukan'], 404);
        }

        $penghuni = KamarPenghuni::getPenghuniByKamar($nama_kamar, $periode_start, $periode_end);

        return response()->json([
            'nama_kamar' => $kamarData->nama_kamar,
            'kapasitas' => $kamarData->kapasitas,
            'penghuni' => $penghuni->map(function($p) {
                return [
                    'id' => $p->student->id,
                    'nama' => $p->student->name,
                    'status' => $p->status_jabatan ?? 'anggota',
                ];
            })
        ]);
    }

    /**
     * Preview data kamar per ruangan sebelum cetak
     */
    public function preview(Request $request)
    {
        $validated = $request->validate([
            'nama_kamar' => 'required|string',
            'periode_start' => 'required|integer|min:2000|max:2100',
            'periode_end' => 'required|integer|min:2000|max:2100|gte:periode_start',
        ]);

        $nama_kamar = $validated['nama_kamar'];
        $periode_start = $validated['periode_start'];
        $periode_end = $validated['periode_end'];

        $records = KamarPenghuni::where('nama_kamar', $nama_kamar)
            ->periode($periode_start, $periode_end)
            ->with('student')
            ->get();

        $kapasitas = optional($records->first())->kapasitas ?? 0;
        $penghuni = $records;

        return view('admin.data-kamar-preview', compact('nama_kamar', 'periode_start', 'periode_end', 'kapasitas', 'penghuni'));
    }

    /**
     * Cetak PDF data kamar per ruangan
     */
    public function cetak(Request $request)
    {
        $validated = $request->validate([
            'nama_kamar' => 'required|string',
            'periode_start' => 'required|integer|min:2000|max:2100',
            'periode_end' => 'required|integer|min:2000|max:2100|gte:periode_start',
        ]);

        $nama_kamar = $validated['nama_kamar'];
        $periode_start = $validated['periode_start'];
        $periode_end = $validated['periode_end'];

        $records = KamarPenghuni::where('nama_kamar', $nama_kamar)
            ->periode($periode_start, $periode_end)
            ->with('student')
            ->get();

        $kapasitas = optional($records->first())->kapasitas ?? 0;
        $penghuni = $records;

        $pdf = Pdf::loadView('admin.data-kamar-pdf', compact('nama_kamar', 'periode_start', 'periode_end', 'kapasitas', 'penghuni'))
            ->setPaper('A4', 'portrait');

        $filename = 'data-kamar-' . preg_replace('/[^A-Za-z0-9_-]+/', '-', strtolower($nama_kamar)) . '-' . $periode_start . '-' . $periode_end . '.pdf';

        return $pdf->download($filename);
    }
}
