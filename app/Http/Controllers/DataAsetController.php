<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;

class DataAsetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Asset::where('status', 'disetujui');

        // Search by asset name
        if ($request->filled('search')) {
            $query->where('nama_asset', 'like', '%' . $request->search . '%');
        }

        // Filter by year
        if ($request->filled('tahun')) {
            $query->whereYear('tanggal_pengadaan', $request->tahun);
        }

        // Filter by month
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_pengadaan', $request->bulan);
        }

        // Filter by date
        if ($request->filled('tanggal')) {
            $query->whereDay('tanggal_pengadaan', $request->tanggal);
        }

        // Filter by condition
        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        // Calculate total based on filtered assets
        $totalHargaAsset = (clone $query)->sum('harga_satuan');

        $assets = $query->paginate(10);

        // Preserve filter params in pagination
        $assets->appends($request->only(['search', 'tahun', 'bulan', 'tanggal', 'kondisi']));

        // Get filter values for view
        $search = $request->search;
        $tahun = $request->tahun;
        $bulan = $request->bulan;
        $tanggal = $request->tanggal;
        $kondisi = $request->kondisi;

        return view('admin.data-aset', compact('assets', 'search', 'tahun', 'bulan', 'tanggal', 'kondisi', 'totalHargaAsset'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $asset = Asset::withTrashed()->findOrFail($id);
        return response()->json($asset);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $asset = Asset::findOrFail($id);
        return response()->json($asset);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $rules = [
            'kondisi' => 'required|in:rusak,pemeliharaan,sudah diperbaiki',
            'biaya_pemeliharaan' => 'nullable|numeric|min:0',
            'deskripsi_kerusakan' => 'nullable|string|max:1000',
            'deskripsi_pemeliharaan' => 'nullable|string|max:1000',
            'tindakan' => 'nullable|string|max:1000',
            'keterangan' => 'nullable|string|max:1000',
            'tanggal_rusak' => 'nullable|date',
        ];

        if ($request->kondisi === 'rusak') {
            $rules['deskripsi_kerusakan'] = 'required|string|max:1000';
            $rules['tanggal_rusak'] = 'required|date';
        }

        if (in_array($request->kondisi, ['pemeliharaan', 'sudah diperbaiki'])) {
            $rules['deskripsi_pemeliharaan'] = 'required|string|max:1000';
            $rules['biaya_pemeliharaan'] = 'required|numeric|min:0';
            $rules['tindakan'] = 'required|string|max:1000';
            $rules['keterangan'] = 'required|string|max:1000';
        }

        $request->validate($rules);

        $asset = Asset::findOrFail($id);

        $updateData = [
            'kondisi' => $request->kondisi,
            'biaya_pemeliharaan' => $request->biaya_pemeliharaan,
            'deskripsi_kerusakan' => $request->deskripsi_kerusakan,
            'deskripsi_pemeliharaan' => $request->deskripsi_pemeliharaan,
            'tindakan' => $request->tindakan,
            'keterangan' => $request->keterangan,
            'tanggal_rusak' => $request->tanggal_rusak,
        ];

        // Set tanggal_rusak to current time if kondisi is rusak and not provided
        if ($request->kondisi === 'rusak' && !$request->filled('tanggal_rusak')) {
            $updateData['tanggal_rusak'] = now();
        }

        // Set tanggal_mulai_perbaikan when status changes to pemeliharaan
        if ($request->kondisi === 'pemeliharaan' && $asset->kondisi !== 'pemeliharaan') {
            $updateData['tanggal_mulai_perbaikan'] = now();
        }

        // Set tanggal_selesai_perbaikan when status changes to sudah diperbaiki
        if ($request->kondisi === 'sudah diperbaiki' && $asset->kondisi !== 'sudah diperbaiki') {
            $updateData['tanggal_selesai_perbaikan'] = now();
        }

        // Update the asset condition and maintenance cost
        $asset->update($updateData);

        // Redirect based on kondisi
        if ($request->kondisi === 'pemeliharaan') {
            return redirect()->route('admin.pemeliharaan.index')->with('success', 'Kondisi asset berhasil diupdate dan dialihkan ke halaman pemeliharaan.');
        } else {
            return redirect()->route('admin.data-aset.index')->with('success', 'Kondisi asset berhasil diupdate.');
        }
    }

    /**
     * Soft delete the specified resource with reason.
     */
    public function softDelete(Request $request, string $id)
    {
        $request->validate([
            'alasan_hapus' => 'required|string|max:255',
        ]);

        $asset = Asset::findOrFail($id);
        $asset->alasan_hapus = $request->alasan_hapus;
        $asset->save();
        $asset->delete();

        return redirect()->route('admin.aset-dihapus.index')->with('success', 'Asset berhasil dihapus.');
    }

    /**
     * Display deleted assets.
     */
    public function deleted(Request $request)
    {
        $query = Asset::onlyTrashed();

        // Search by name, code, description
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_asset', 'like', "%{$search}%")
                  ->orWhere('kode_aset', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        // Filter by pengadaan date
        if ($request->filled('tahun')) {
            $query->whereYear('tanggal_pengadaan', $request->tahun);
        }
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_pengadaan', $request->bulan);
        }
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_pengadaan', $request->tanggal);
        }

        // Filter by deleted_at date
        if ($request->filled('deleted_tahun')) {
            $query->whereYear('deleted_at', $request->deleted_tahun);
        }
        if ($request->filled('deleted_bulan')) {
            $query->whereMonth('deleted_at', $request->deleted_bulan);
        }
        if ($request->filled('deleted_tanggal')) {
            $query->whereDate('deleted_at', $request->deleted_tanggal);
        }

        $assets = $query->paginate(10)->appends($request->query());

        $search = $request->search;
        $tahun = $request->tahun;
        $bulan = $request->bulan;
        $tanggal = $request->tanggal;
        $deleted_tahun = $request->deleted_tahun;
        $deleted_bulan = $request->deleted_bulan;
        $deleted_tanggal = $request->deleted_tanggal;

        return view('admin.aset-dihapus', compact(
            'assets', 'search', 'tahun', 'bulan', 'tanggal',
            'deleted_tahun', 'deleted_bulan', 'deleted_tanggal'
        ));
    }

    /**
     * Restore the specified soft deleted resource.
     */
    public function restore(string $id)
    {
        $asset = Asset::withTrashed()->findOrFail($id);
        $asset->restore();

        // Clear the alasan_hapus when restoring
        $asset->alasan_hapus = null;
        $asset->save();

        return redirect()->route('admin.aset-dihapus.index')->with('success', 'Asset berhasil dipulihkan.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $asset = Asset::findOrFail($id);
        $asset->delete();

        return redirect()->route('admin.aset-dihapus.index')->with('success', 'Asset berhasil dihapus.');
    }

    /**
     * Permanently delete a trashed asset.
     */
    public function forceDelete(string $id)
    {
        $asset = Asset::withTrashed()->findOrFail($id);
        if ($asset->trashed()) {
            $asset->forceDelete();
            return redirect()->route('admin.aset-dihapus.index')->with('success', 'Asset dihapus permanen.');
        }
        return redirect()->route('admin.aset-dihapus.index')->with('error', 'Asset tidak dalam status dihapus.');
    }

    /**
     * Bulk permanently delete trashed assets matching current filters.
     */
    public function bulkForceDelete(Request $request)
    {
        $query = Asset::onlyTrashed();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_asset', 'like', "%{$search}%")
                  ->orWhere('kode_aset', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }
        if ($request->filled('tahun')) {
            $query->whereYear('tanggal_pengadaan', $request->tahun);
        }
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_pengadaan', $request->bulan);
        }
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_pengadaan', $request->tanggal);
        }
        if ($request->filled('deleted_tahun')) {
            $query->whereYear('deleted_at', $request->deleted_tahun);
        }
        if ($request->filled('deleted_bulan')) {
            $query->whereMonth('deleted_at', $request->deleted_bulan);
        }
        if ($request->filled('deleted_tanggal')) {
            $query->whereDate('deleted_at', $request->deleted_tanggal);
        }

        $count = 0;
        $query->chunkById(200, function ($assets) use (&$count) {
            foreach ($assets as $asset) {
                $asset->forceDelete();
                $count++;
            }
        }, 'id');

        return redirect()->route('admin.aset-dihapus.index')
            ->with('success', "Berhasil menghapus permanen {$count} aset sesuai filter.");
    }

    /**
     * Print asset label PDF
     */
    public function printLabel(Request $request, string $id)
    {
        $asset = Asset::findOrFail($id);

        $pdf = Pdf::loadView('admin.asset-label-pdf', compact('asset'))
            ->setPaper('A6', 'landscape');

        $filename = 'label-aset-' . $asset->kode_aset . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Preview data aset sebelum cetak
     */
    public function preview(Request $request)
    {
        try {
            $query = Asset::where('status', 'disetujui');

            // Search by asset name
            if ($request->filled('search')) {
                $query->where('nama_asset', 'like', '%' . $request->search . '%');
            }

            // Filter by year
            if ($request->filled('tahun')) {
                $query->whereYear('tanggal_pengadaan', $request->tahun);
            }

            // Filter by month
            if ($request->filled('bulan')) {
                $query->whereMonth('tanggal_pengadaan', $request->bulan);
            }

            // Filter by date
            if ($request->filled('tanggal')) {
                $query->whereDay('tanggal_pengadaan', $request->tanggal);
            }

            // Filter by condition
            if ($request->filled('kondisi')) {
                $query->where('kondisi', $request->kondisi);
            }

            $assets = $query->get();

            // Get filter values for view
            $search = $request->search;
            $tahun = $request->tahun;
            $bulan = $request->bulan;
            $tanggal = $request->tanggal;
            $kondisi = $request->kondisi;

            return view('admin.data-aset-preview', compact('assets', 'search', 'tahun', 'bulan', 'tanggal', 'kondisi'));
        } catch (\Exception $e) {
            // Log the error and return a simple error view
            Log::error('Error in data-aset preview: ' . $e->getMessage());
            return view('admin.error', ['message' => 'Error loading preview: ' . $e->getMessage()]);
        }
    }

    /**
     * Cetak PDF dari preview
     */
    public function cetak(Request $request)
    {
        try {
            $query = Asset::where('status', 'disetujui');

            // Search by asset name
            if ($request->filled('search')) {
                $query->where('nama_asset', 'like', '%' . $request->search . '%');
            }

            // Filter by year
            if ($request->filled('tahun')) {
                $query->whereYear('tanggal_pengadaan', $request->tahun);
            }

            // Filter by month
            if ($request->filled('bulan')) {
                $query->whereMonth('tanggal_pengadaan', $request->bulan);
            }

            // Filter by date
            if ($request->filled('tanggal')) {
                $query->whereDay('tanggal_pengadaan', $request->tanggal);
            }

            // Filter by condition
            if ($request->filled('kondisi')) {
                $query->where('kondisi', $request->kondisi);
            }

            $assets = $query->get();

            // Get filter values for view
            $search = $request->search;
            $tahun = $request->tahun;
            $bulan = $request->bulan;
            $tanggal = $request->tanggal;
            $kondisi = $request->kondisi;

            $pdf = Pdf::loadView('admin.data-aset-pdf', compact('assets', 'search', 'tahun', 'bulan', 'tanggal', 'kondisi'))
                ->setPaper('A4', 'landscape');

            $filename = 'data-aset';
            if ($search) $filename .= "-search-{$search}";
            if ($tahun) $filename .= "-{$tahun}";
            if ($bulan) $filename .= "-{$bulan}";
            if ($tanggal) $filename .= "-{$tanggal}";
            if ($kondisi) $filename .= "-{$kondisi}";
            $filename .= '.pdf';

            return $pdf->download($filename);
        } catch (\Exception $e) {
            // Log the error and return a simple error response
            Log::error('Error in data-aset PDF generation: ' . $e->getMessage());
            return response('Error generating PDF: ' . $e->getMessage(), 500);
        }
    }
}
