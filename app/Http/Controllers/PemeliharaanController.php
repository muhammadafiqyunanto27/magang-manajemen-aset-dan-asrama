<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;

class PemeliharaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Paginate maintenance assets so view helpers like ->hasPages() work
        $assets = Asset::where('status', 'disetujui')->where('kondisi', 'pemeliharaan')->paginate(10);
        return view('admin.pemeliharaan', compact('assets'));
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
        $asset = Asset::findOrFail($id);
        return response()->json($asset);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'biaya_pemeliharaan' => 'required|numeric|min:0',
            'kondisi' => 'required|in:rusak,sudah diperbaiki',
        ]);

        $asset = Asset::findOrFail($id);

        // If status is "sudah diperbaiki", set kondisi to "baik" and set tanggal_selesai_perbaikan
        if ($request->kondisi === 'sudah diperbaiki') {
            $kondisi = 'baik';
            $asset->tanggal_selesai_perbaikan = now();
        } else {
            $kondisi = $request->kondisi;
        }

        $asset->update([
            'biaya_pemeliharaan' => $request->biaya_pemeliharaan,
            'kondisi' => $kondisi,
            'tanggal_selesai_perbaikan' => $asset->tanggal_selesai_perbaikan,
        ]);

        $message = $request->kondisi === 'sudah diperbaiki'
            ? 'Asset berhasil diperbaiki dan dikembalikan ke kondisi baik.'
            : 'Asset dikembalikan ke status rusak.';

        return redirect()->route('admin.pemeliharaan.index')->with('success', $message);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
