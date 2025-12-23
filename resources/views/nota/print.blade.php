<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota {{ $nota->nomorfaktur }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background: white;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border: 1px solid #ddd;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }

        .header h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .header p {
            color: #666;
            font-size: 14px;
        }

        .invoice-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-section {
            font-size: 13px;
        }

        .info-section h3 {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 8px;
            text-transform: uppercase;
            color: #333;
        }

        .info-section p {
            margin: 3px 0;
            color: #555;
        }

        .invoice-meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
            padding: 15px;
            background: #f5f5f5;
            border-radius: 5px;
            font-size: 13px;
        }

        .invoice-meta div {
            display: flex;
            justify-content: space-between;
        }

        .invoice-meta strong {
            min-width: 120px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        table thead {
            background: #333;
            color: white;
        }

        table th {
            padding: 12px;
            text-align: left;
            font-size: 13px;
            font-weight: bold;
        }

        table td {
            padding: 10px 12px;
            font-size: 13px;
            border-bottom: 1px solid #ddd;
        }

        table tbody tr:nth-child(even) {
            background: #f9f9f9;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .summary {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 30px;
        }

        .summary-box {
            width: 300px;
            border: 1px solid #ddd;
            background: #f5f5f5;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
            font-size: 13px;
        }

        .summary-row.total {
            background: #333;
            color: white;
            font-weight: bold;
            font-size: 16px;
        }

        .footer {
            text-align: center;
            font-size: 12px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 20px;
            margin-top: 30px;
        }

        .no-data {
            text-align: center;
            padding: 20px;
            color: #999;
            font-style: italic;
        }

        @media print {
            body {
                padding: 0;
                background: white;
            }
            .container {
                border: none;
                padding: 0;
                max-width: 100%;
            }
            .no-print {
                display: none;
            }
        }

        .print-button {
            text-align: center;
            margin-bottom: 20px;
        }

        .print-button button {
            padding: 10px 20px;
            background: #333;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .print-button button:hover {
            background: #555;
        }
    </style>
</head>
<body>

    <div class="print-button no-print">
        <button onclick="window.print()">🖨️ Cetak Nota</button>
        <button onclick="window.history.back()" style="background: #666; margin-left: 10px;">← Kembali</button>
    </div>

    <div class="container">
        <div class="header">
            <h1>BENGKEL NOTA</h1>
            <p>Nota / Invoice Layanan Bengkel</p>
        </div>

        <div class="invoice-info">
            <div class="info-section">
                <h3>Informasi Pelanggan</h3>
                <p><strong>Nama:</strong> {{ $nota->kendaraan?->pelanggan?->nama ?? 'N/A' }}</p>
                <p><strong>Telepon:</strong> {{ $nota->kendaraan?->pelanggan?->telepon ?? 'N/A' }}</p>
                <p><strong>Alamat:</strong> {{ $nota->kendaraan?->pelanggan?->alamat ?? 'N/A' }}</p>
            </div>

            <div class="info-section">
                <h3>Informasi Kendaraan</h3>
                <p><strong>Nomor Plat:</strong> {{ $nota->nomorplat }}</p>
                <p><strong>Nama Kendaraan:</strong> {{ $nota->kendaraan?->namakendaraan ?? 'N/A' }}</p>
            </div>
        </div>

        <div class="invoice-meta">
            <div>
                <strong>Nomor Faktur:</strong>
                <span>{{ $nota->nomorfaktur }}</span>
            </div>
            <div>
                <strong>Tanggal:</strong>
                <span>{{ \Carbon\Carbon::parse($nota->tanggal)->format('d/m/Y') }}</span>
            </div>
            <div>
                <strong>Jam:</strong>
                <span>{{ $nota->jam }}</span>
            </div>
            <div>
                <strong>Kasir:</strong>
                <span>{{ $nota->kasir?->namapegawai ?? 'N/A' }}</span>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Layanan</th>
                    <th>Harga Satuan</th>
                    <th class="text-right">Qty</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($details as $detail)
                    <tr>
                        <td>{{ $detail->layanan->namabarangdanlayanan }}</td>
                        <td class="text-right">Rp {{ number_format($detail->layanan->harga, 0, ',', '.') }}</td>
                        <td class="text-right">{{ $detail->quantity }}</td>
                        <td class="text-right"><strong>Rp {{ number_format($detail->netto, 0, ',', '.') }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="no-data">Tidak ada detail layanan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="summary">
            <div class="summary-box">
                <div class="summary-row">
                    <span>Subtotal Layanan</span>
                    <strong>Rp {{ number_format($totalDetail, 0, ',', '.') }}</strong>
                </div>
                <div class="summary-row">
                    <span>Diskon</span>
                    <strong>- Rp {{ number_format($nota->diskon ?? 0, 0, ',', '.') }}</strong>
                </div>
                <div class="summary-row total">
                    <span>Grand Total</span>
                    <strong>Rp {{ number_format($grandTotal, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>

        @if ($nota->memo)
            <div style="background: #f5f5f5; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                <h4 style="font-size: 12px; margin-bottom: 5px;">Catatan / Memo</h4>
                <p style="font-size: 13px; color: #666;">{{ $nota->memo }}</p>
            </div>
        @endif

        <div class="footer">
            <p>Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}</p>
            <p>Terima kasih telah mempercayai kami</p>
        </div>
    </div>

</body>
</html>