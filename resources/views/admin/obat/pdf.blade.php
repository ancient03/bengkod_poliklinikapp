<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Obat</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1e293b;
        }

        h2 {
            margin: 0 0 4px 0;
            font-size: 16px;
        }

        .meta {
            margin-bottom: 14px;
            font-size: 10px;
            color: #64748b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #f1f5f9;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }
    </style>
</head>

<body>
    <h2>Laporan Data Obat</h2>
    <div class="meta">Dicetak pada: {{ now()->format('d/m/Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th>Nama Obat</th>
                <th>Kemasan</th>
                <th class="text-right">Stok</th>
                <th class="text-right">Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($obats as $obat)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $obat->nama_obat }}</td>
                    <td>{{ $obat->kemasan ?? '-' }}</td>
                    <td class="text-right">{{ $obat->stok ?? 0 }}</td>
                    <td class="text-right">Rp {{ number_format($obat->harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data obat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
