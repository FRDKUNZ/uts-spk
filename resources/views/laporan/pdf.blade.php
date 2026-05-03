<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan SPK Lokasi Cafe</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; }
        h1, h2 { margin: 0; }
        .muted { color: #64748b; }
        .card { border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px; margin-top: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #0f172a; color: #fff; text-align: left; }
        th, td { border: 1px solid #e2e8f0; padding: 8px; }
        .best { background: #fef3c7; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Laporan Keputusan Lokasi Cabang Cafe</h1>
    <p class="muted">Dibuat pada {{ $generatedAt->format('d M Y H:i') }}</p>

    <div class="card">
        <h2>Ringkasan AHP</h2>
        <p>Lambda Max: {{ number_format($ahp['lambdaMax'], 6) }} | CI: {{ number_format($ahp['ci'], 6) }} | CR: {{ number_format($ahp['cr'], 6) }} | Status: {{ $ahp['isConsistent'] ? 'Konsisten' : 'Tidak konsisten' }}</p>
        <table>
            <thead><tr><th>Kriteria</th><th>Tipe</th><th>Bobot</th></tr></thead>
            <tbody>
                @foreach ($ahp['criteria'] as $index => $criterion)
                    <tr><td>{{ $criterion->nama }}</td><td>{{ $criterion->tipe }}</td><td>{{ number_format($ahp['weights'][$index] ?? 0, 6) }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2>Ranking Weighted Product</h2>
        <table>
            <thead><tr><th>Ranking</th><th>Lokasi</th><th>Nilai S</th><th>Nilai V</th></tr></thead>
            <tbody>
                @foreach ($ranking as $row)
                    <tr class="{{ $row['ranking'] === 1 ? 'best' : '' }}">
                        <td>#{{ $row['ranking'] }}</td>
                        <td>{{ $row['alternatif']->nama_lokasi }}</td>
                        <td>{{ number_format($row['nilai_s'], 10) }}</td>
                        <td>{{ number_format($row['nilai_wp'], 10) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
