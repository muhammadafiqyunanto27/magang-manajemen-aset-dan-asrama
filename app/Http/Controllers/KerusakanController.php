<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;

class KerusakanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Paginate damaged assets so view helpers like ->hasPages() work
        $assets = Asset::where('status', 'disetujui')->where('kondisi', 'rusak')->paginate(10);
        return view('admin.kerusakan', compact('assets'));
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
        $request->validate([
            'kondisi' => 'required|in:pemeliharaan',
            'biaya_pemeliharaan' => 'required|numeric|min:0',
        ]);

        $asset = Asset::findOrFail($id);

        // Set tanggal_rusak if not set
        if (!$asset->tanggal_rusak) {
            $asset->tanggal_rusak = now();
        }

        // Set tanggal_mulai_perbaikan when moving to pemeliharaan
        $asset->tanggal_mulai_perbaikan = now();

        $asset->update([
            'kondisi' => $request->kondisi,
            'biaya_pemeliharaan' => $request->biaya_pemeliharaan,
            'tanggal_rusak' => $asset->tanggal_rusak,
            'tanggal_mulai_perbaikan' => $asset->tanggal_mulai_perbaikan,
        ]);

        return redirect()->route('admin.kerusakan.index')->with('success', 'Asset berhasil dipindahkan ke pemeliharaan.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
