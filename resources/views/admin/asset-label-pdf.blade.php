<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Label Aset - {{ $asset->nama_asset }}</title>
    <style>
        @page {
            size: 105mm 74.25mm;
            margin: 0;
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            width: 105mm;
            height: 74.25mm;
        }
        .label-card {
            width: 100%;
            background: white;
            border: 2px solid #2563eb;
            margin: 0;
            padding: 0;
        }
        .card-header {
            background: #2563eb;
            color: white;
            text-align: center;
            padding: 8px 12px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .card-body {
            padding: 12px 15px;
        }
        .field-row {
            margin-bottom: 10px;
            border-left: 3px solid #2563eb;
            padding-left: 10px;
        }
        .field-row:last-child {
            margin-bottom: 0;
        }
        .field-label {
            font-size: 9px;
            color: #666;
            text-transform: uppercase;
            margin-bottom: 2px;
            font-weight: bold;
        }
        .field-value {
            font-size: 12px;
            color: #000;
            font-weight: bold;
            line-height: 1.3;
        }
        .asset-name {
            font-size: 13px;
            color: #000;
        }
        .card-footer {
            background: #f3f4f6;
            text-align: center;
            padding: 6px;
            border-top: 1px solid #ccc;
        }
        .barcode {
            font-family: 'Courier New', monospace;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="label-card">
        <div class="card-header">
            Label Aset
        </div>
        <div class="card-body">
            <div class="field-row">
                <div class="field-label">Kode Aset</div>
                <div class="field-value">{{ $asset->kode_aset }}</div>
            </div>
            <div class="field-row">
                <div class="field-label">Nama Aset</div>
                <div class="field-value asset-name">{{ $asset->nama_asset }}</div>
            </div>
            <div class="field-row">
                <div class="field-label">Tanggal Pengadaan</div>
                <div class="field-value">{{ $asset->tanggal_pengadaan ? \Carbon\Carbon::parse($asset->tanggal_pengadaan)->format('d F Y') : 'N/A' }}</div>
            </div>
        </div>
        <div class="card-footer">
            <div class="barcode">{{ $asset->kode_aset }}</div>
        </div>
    </div>
</body>
</html>
