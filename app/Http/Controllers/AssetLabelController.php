<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AssetLabelController extends Controller
{
    /**
     * Generate PDF label for a specific asset
     */
    public function generateLabel($id)
    {
        $asset = Asset::findOrFail($id);

        $data = [
            'asset' => $asset,
            'qr_code' => $this->generateQRCode($asset->kode_aset),
        ];

        $pdf = Pdf::loadView('admin.asset-label-pdf', $data);
        $pdf->setPaper('a6', 'landscape'); // Small label size

        return $pdf->download('label-' . $asset->kode_aset . '.pdf');
    }

    /**
     * Generate QR code data (placeholder - you might want to use a QR library)
     */
    private function generateQRCode($kode_aset)
    {
        // For now, return the kode_aset as text
        // You can integrate a QR code library like simplesoftwareio/simple-qrcode
        return $kode_aset;
    }
}