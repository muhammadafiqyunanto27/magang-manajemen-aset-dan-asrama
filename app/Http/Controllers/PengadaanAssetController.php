<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;

class PengadaanAssetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Asset::whereIn('status', ['pengajuan', 'ditolak']);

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

        // Clone filters to compute totals within current filters
        $sumPengajuanQuery = (clone $query)->where('status', 'pengajuan');
        $sumDitolakQuery   = (clone $query)->where('status', 'ditolak');
        $assets = $query->paginate(10);

        // Get filter values for view
        $search = $request->search;
        $tahun = $request->tahun;
        $bulan = $request->bulan;
        $tanggal = $request->tanggal;

        $totalPengajuan = $sumPengajuanQuery->sum('harga_satuan');
        $totalDitolak   = $sumDitolakQuery->sum('harga_satuan');


        return view('admin.pengadaan-asset', compact('assets', 'search', 'tahun', 'bulan', 'tanggal', 'totalPengajuan', 'totalDitolak'));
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
        $request->validate([
            'kode_aset' => 'required|string|max:255|unique:assets,kode_aset',
            'nama_asset' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga_satuan' => 'required|numeric|min:0',
        ]);

        Asset::create([
            'kode_aset' => $request->kode_aset,
            'nama_asset' => $request->nama_asset,
            'deskripsi' => $request->deskripsi,
            'tanggal_pengajuan' => now(),
            'harga_satuan' => $request->harga_satuan,
            'status' => 'pengajuan',
        ]);

        return redirect()->route('admin.pengadaan-asset.index')->with('success', 'Pengajuan asset berhasil dikirim.');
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
        $asset = Asset::findOrFail($id);
        return response()->json($asset);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'kode_aset' => 'required|string|max:255|unique:assets,kode_aset,' . $id,
            'nama_asset' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga_satuan' => 'required|numeric|min:0',
        ]);

        $asset = Asset::findOrFail($id);
        $asset->update([
            'kode_aset' => $request->kode_aset,
            'nama_asset' => $request->nama_asset,
            'deskripsi' => $request->deskripsi,
            'harga_satuan' => $request->harga_satuan,
            'status' => 'pengajuan',
            'tanggal_pengajuan' => now(),
        ]);

        return redirect()->route('admin.pengadaan-asset.index')->with('success', 'Pengajuan asset berhasil dikirim ulang.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $asset = Asset::findOrFail($id);
        $asset->delete();

        return redirect()->route('admin.pengadaan-asset.index')->with('success', 'Pengajuan asset berhasil dihapus.');
    }

    public function ajukanLagi($id)
    {
        $asset = Asset::findOrFail($id);
        $asset->update([
            'status' => 'pengajuan',
            'tanggal_pengajuan' => now(),
        ]);

        return redirect()->route('admin.pengadaan-asset.index')->with('success', 'Asset berhasil diajukan lagi.');
    }

    public function getSummaryPrice($tahun, $bulan)
    {
        $totalPrice = Asset::where('status', 'diajukan')
            ->whereYear('tanggal_pengajuan', $tahun)
            ->whereMonth('tanggal_pengajuan', $bulan)
            ->sum('harga_satuan');

        return response()->json(['total_price' => $totalPrice]);
    }
}
