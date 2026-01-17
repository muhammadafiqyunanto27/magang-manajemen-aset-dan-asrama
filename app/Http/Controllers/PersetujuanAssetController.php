<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;

class PersetujuanAssetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Asset::query();

        // Search by asset name
        if ($request->filled('search')) {
            $query->where('nama_asset', 'like', '%' . $request->search . '%');
        }

        // Filter by year
        if ($request->filled('tahun')) {
            $query->whereYear('tanggal_pengajuan', $request->tahun);
        }

        // Filter by month
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_pengajuan', $request->bulan);
        }

        // Filter by date
        if ($request->filled('tanggal')) {
            $query->whereDay('tanggal_pengajuan', $request->tanggal);
        }

        // Base filtered query for pengajuan
        $filteredPengajuan = (clone $query)->where('status', 'pengajuan');
        if ($request->filled('search')) {
            $filteredPengajuan->where('nama_asset', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('tahun')) {
            $filteredPengajuan->whereYear('tanggal_pengajuan', $request->tahun);
        }
        if ($request->filled('bulan')) {
            $filteredPengajuan->whereMonth('tanggal_pengajuan', $request->bulan);
        }
        if ($request->filled('tanggal')) {
            $filteredPengajuan->whereDay('tanggal_pengajuan', $request->tanggal);
        }

        // Base filtered query for ditolak with same filters
        $filteredDitolak = (clone $query)->where('status', 'ditolak');
        if ($request->filled('search')) {
            $filteredDitolak->where('nama_asset', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('tahun')) {
            $filteredDitolak->whereYear('tanggal_pengajuan', $request->tahun);
        }
        if ($request->filled('bulan')) {
            $filteredDitolak->whereMonth('tanggal_pengajuan', $request->bulan);
        }
        if ($request->filled('tanggal')) {
            $filteredDitolak->whereDay('tanggal_pengajuan', $request->tanggal);
        }

        // Totals
        $totalPengajuan = $filteredPengajuan->sum('harga_satuan');
        $totalDitolak = $filteredDitolak->sum('harga_satuan');

        // Paginated list for current view (pengajuan only)
        $assets = $filteredPengajuan->paginate(10);

        // Get filter values for view
        $search = $request->search;
        $tahun = $request->tahun;
        $bulan = $request->bulan;
        $tanggal = $request->tanggal;

        return view('admin.persetujuan-asset', compact('assets', 'search', 'tahun', 'bulan', 'tanggal', 'totalPengajuan', 'totalDitolak'));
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
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function approve($id)
    {
        $asset = Asset::findOrFail($id);
        $asset->update([
            'status' => 'disetujui',
            'tanggal_pengadaan' => now(),
            'tanggal_disetujui' => now(),
            'kondisi' => 'baik',
        ]);

        return redirect()->route('admin.persetujuan-asset.index')->with('success', 'Asset berhasil disetujui.');
    }

    public function reject($id)
    {
        $asset = Asset::findOrFail($id);
        $asset->update([
            'status' => 'ditolak',
        ]);

        return redirect()->route('admin.persetujuan-asset.index')->with('success', 'Asset berhasil ditolak.');
    }
}
