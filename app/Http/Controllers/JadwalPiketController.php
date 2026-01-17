<?php

namespace App\Http\Controllers;

use App\Models\JadwalPiket;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Validation\Rule;

class JadwalPiketController extends Controller
{
    /**
     * Ambil jadwal berdasarkan periode (bulan & pekan)
     */
    private function getJadwalByPeriode(int $bulan, int $pekan)
    {
        return JadwalPiket::with('student')
            ->bulan($bulan)
            ->pekan($pekan)
            ->orderByRaw("FIELD(hari, '" . implode("','", JadwalPiket::hariList()) . "')")
            ->get()
            ->groupBy('hari');
    }

    /**
     * Halaman utama jadwal piket
     */
    public function index(Request $request)
    {
        $bulan = $request->filled('bulan') ? (int) $request->input('bulan') : (int) now()->month;
        $pekan = $request->filled('pekan') ? (int) $request->input('pekan') : 1;

        $jadwal = $this->getJadwalByPeriode($bulan, $pekan);
        $students = Student::all();

        return view('admin.jadwal-piket', compact('jadwal', 'students', 'bulan', 'pekan'));
    }

    /**
     * Simpan jadwal manual
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'hari'      => ['required', 'string', Rule::in(JadwalPiket::hariList())],
            'tempat'    => 'required|string|max:100',
            'student_id' => [
                'required',
                'exists:students,id',
                function ($attribute, $value, $fail) use ($request) {
                    $exists = JadwalPiket::where('bulan', $request->bulan)
                        ->where('pekan', $request->pekan)
                        ->where('hari', $request->hari)
                        ->where('tempat', $request->tempat)
                        ->where('student_id', $value)
                        ->exists();
                    if ($exists) {
                        $fail('Jadwal piket untuk student ini di hari dan tempat yang sama dalam periode ini sudah ada.');
                    }
                },
            ],
            'status'    => ['required', 'string', Rule::in(JadwalPiket::statusList())],
            'bulan'     => 'required|integer|min:1|max:12',
            'pekan'     => 'required|integer|min:1|max:5',
        ]);

        JadwalPiket::create($validated);

        return redirect()->route('admin.jadwal-piket.index')
            ->with('success', '✅ Jadwal piket berhasil ditambahkan.');
    }

    /**
     * Generate jadwal otomatis atau manual
     */
    public function generate(Request $request)
    {
        $validated = $request->validate([
            'jumlah_hari'     => 'required|integer|min:1|max:' . count(JadwalPiket::hariList()),
            'jumlah_tempat'   => 'required|integer|min:1',
            'jumlah_anggota'  => 'required|integer|min:1',
            'hari_custom'     => 'nullable|array',
            'hari_custom.*'   => ['string', 'max:20', Rule::in(JadwalPiket::hariList())],
            'tempat_custom'   => 'nullable|array',
            'tempat_custom.*' => 'string|max:100',
            'bulan'           => 'required|integer|min:1|max:12',
            'pekan'           => 'required|integer|min:1|max:5',
            'is_manual'       => 'nullable|boolean',
            'santri_manual'   => 'nullable|array',
        ]);

        // Check if this is manual generation with specific santri
        $isManual = $request->has('is_manual') && $request->input('is_manual');

        if ($isManual && $request->has('santri_manual')) {
            return $this->generateManual($request, $validated);
        }

        // Original automatic generation logic
        $students = Student::inRandomOrder()->get();
        if ($students->isEmpty()) {
            return back()->with('error', '❌ Tidak ada data student.');
        }

        // Use custom hari or default hari list
        $hariDipakai = $validated['hari_custom'] ?? array_slice(JadwalPiket::hariList(), 0, $validated['jumlah_hari']);

        // Use custom tempat or generate default tempat names
        $defaultTempat = ['Dapur', 'Kamar Mandi', 'Ruang Kelas', 'Masjid', 'Halaman', 'Taman', 'Gudang', 'Kantin'];
        $tempatDipakai = $validated['tempat_custom'] ?? array_slice($defaultTempat, 0, $validated['jumlah_tempat']);

        // Ensure we have enough tempat
        if (count($tempatDipakai) < $validated['jumlah_tempat']) {
            for ($i = count($tempatDipakai); $i < $validated['jumlah_tempat']; $i++) {
                $tempatDipakai[] = 'Tempat ' . ($i + 1);
            }
        }

        try {
            $createdCount = 0;

            DB::transaction(function () use ($hariDipakai, $tempatDipakai, $students, $validated, &$createdCount) {
                // Hapus jadwal lama untuk periode ini
                JadwalPiket::resetPeriode($validated['bulan'], $validated['pekan']);

                $index = 0;
                $totalStudents = $students->count();

                foreach ($hariDipakai as $hari) {
                    foreach ($tempatDipakai as $tempat) {
                        for ($i = 1; $i <= $validated['jumlah_anggota']; $i++) {
                            try {
                                JadwalPiket::create([
                                    'hari'      => ucfirst(strtolower($hari)),
                                    'tempat'    => ucfirst(strtolower($tempat)),
                                    'student_id' => $students[$index % $totalStudents]->id,
                                    'status'    => 'Belum Piket',
                                    'bulan'     => $validated['bulan'],
                                    'pekan'     => $validated['pekan'],
                                ]);
                                $createdCount++;
                            } catch (\Illuminate\Database\QueryException $e) {
                                // Skip duplicates silently
                                if ($e->getCode() !== '23000') {
                                    throw $e;
                                }
                            }
                            $index++;
                        }
                    }
                }

                if ($createdCount === 0) {
                    throw new \Exception('Tidak ada jadwal yang berhasil dibuat. Periksa data student dan parameter.');
                }
            });

            return redirect()->route('admin.jadwal-piket.index', ['bulan' => $validated['bulan'], 'pekan' => $validated['pekan']])
                ->with('success','✅ Jadwal piket berhasil digenerate! ' . $createdCount . ' entri dibuat.');
        } catch (\Throwable $e) {
            return back()->with('error','⚠️ Terjadi kesalahan: '.$e->getMessage());
        }
    }

    /**
     * Generate jadwal manual dengan santri yang dipilih
     */
    private function generateManual(Request $request, array $validated)
    {
        try {
            $createdCount = 0;
            $santriManual = $request->input('santri_manual', []);
            $hariCustom = $validated['hari_custom'] ?? [];
            $tempatCustom = $validated['tempat_custom'] ?? [];

            if (empty($santriManual)) {
                return back()->with('error', '❌ Tidak ada data santri yang dipilih.');
            }

            DB::transaction(function () use ($santriManual, $hariCustom, $tempatCustom, $validated, &$createdCount) {
                // Hapus jadwal lama untuk periode ini
                JadwalPiket::resetPeriode($validated['bulan'], $validated['pekan']);

                foreach ($santriManual as $hariIdx => $tempatData) {
                    $hari = $hariCustom[$hariIdx] ?? null;
                    if (!$hari) continue;

                    foreach ($tempatData as $tempatIdx => $santriIds) {
                        $tempat = $tempatCustom[$tempatIdx] ?? null;
                        if (!$tempat) continue;

                        foreach ($santriIds as $santriId) {
                            if (empty($santriId)) continue;

                            try {
                                JadwalPiket::create([
                                    'hari'       => ucfirst(strtolower($hari)),
                                    'tempat'     => ucfirst(strtolower($tempat)),
                                    'student_id' => $santriId,
                                    'status'     => 'Belum Piket',
                                    'bulan'      => $validated['bulan'],
                                    'pekan'      => $validated['pekan'],
                                ]);
                                $createdCount++;
                            } catch (\Illuminate\Database\QueryException $e) {
                                // Skip duplicates
                                if ($e->getCode() !== '23000') {
                                    throw $e;
                                }
                            }
                        }
                    }
                }

                if ($createdCount === 0) {
                    throw new \Exception('Tidak ada jadwal yang berhasil dibuat. Periksa data santri yang dipilih.');
                }
            });

            return redirect()->route('admin.jadwal-piket.index', ['bulan' => $validated['bulan'], 'pekan' => $validated['pekan']])
                ->with('success', '✅ Jadwal piket manual berhasil dibuat! ' . $createdCount . ' entri dibuat.');
        } catch (\Throwable $e) {
            return back()->with('error', '⚠️ Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Toggle status
     */
    public function toggle(JadwalPiket $jadwalPiket)
    {
        try {
            $jadwalPiket->toggleStatus();

            return response()->json([
                'success' => true,
                'status'  => $jadwalPiket->status
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah status.'
            ], 500);
        }
    }

    /**
     * Reset semua jadwal di bulan & pekan tertentu
     */
    public function reset(Request $request)
    {
        $bulan = (int) $request->get('bulan', now()->month);
        $pekan = (int) $request->get('pekan', 1);

        JadwalPiket::resetPeriode($bulan, $pekan);

        return redirect()->route('admin.jadwal-piket.index', ['bulan' => $bulan, 'pekan' => $pekan])
            ->with('success','✅ Jadwal piket bulan '.$bulan.' pekan '.$pekan.' berhasil direset!');
    }

    /**
     * Update jadwal
     */
    public function update(Request $request, JadwalPiket $jadwalPiket)
    {
        $validated = $request->validate([
            'hari'      => ['required', 'string', Rule::in(JadwalPiket::hariList())],
            'tempat'    => 'required|string|max:100',
            'student_id' => [
                'required',
                'exists:students,id',
                function ($attribute, $value, $fail) use ($request, $jadwalPiket) {
                    $exists = JadwalPiket::where('bulan', $request->bulan)
                        ->where('pekan', $request->pekan)
                        ->where('hari', $request->hari)
                        ->where('tempat', $request->tempat)
                        ->where('student_id', $value)
                        ->where('id', '!=', $jadwalPiket->id)
                        ->exists();
                    if ($exists) {
                        $fail('Jadwal piket untuk student ini di hari dan tempat yang sama dalam periode ini sudah ada.');
                    }
                },
            ],
            'status'    => ['required', 'string', Rule::in(JadwalPiket::statusList())],
            'bulan'     => 'required|integer|min:1|max:12',
            'pekan'     => 'required|integer|min:1|max:5',
        ]);

        $jadwalPiket->update($validated);

        return redirect()->route('admin.jadwal-piket.index', ['bulan' => $validated['bulan'], 'pekan' => $validated['pekan']])
            ->with('success', '✅ Jadwal piket berhasil diperbarui.');
    }

    /**
     * Hapus jadwal
     */
    public function destroy(JadwalPiket $jadwalPiket)
    {
        $jadwalPiket->delete();

        return redirect()->back()->with('success','✅ Jadwal berhasil dihapus.');
    }

    /**
     * Preview jadwal sebelum cetak
     */
    public function preview(Request $request)
    {
        $bulan = (int) $request->get('bulan', now()->month);
        $pekan = (int) $request->get('pekan', 1);

        $jadwal = $this->getJadwalByPeriode($bulan, $pekan);

        return view('admin.jadwal-piket-preview', compact('jadwal','bulan','pekan'));
    }

    /**
     * Cetak PDF dari preview
     */
    public function cetak(Request $request)
    {
        $bulan = (int) $request->get('bulan', now()->month);
        $pekan = (int) $request->get('pekan', 1);

        $jadwal = $this->getJadwalByPeriode($bulan, $pekan);

        $pdf = Pdf::loadView('admin.jadwal-piket-pdf', compact('jadwal','bulan','pekan'))
            ->setPaper('A4', 'portrait');

        return $pdf->download("jadwal-piket-bulan{$bulan}-pekan{$pekan}.pdf");
    }
}
