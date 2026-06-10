<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Barang Keluar — MotorSpare</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #333; }
        h1 { font-size: 16px; margin-bottom: 4px; }
        .meta { color: #666; margin-bottom: 20px; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #dc2626; color: white; padding: 8px 6px; text-align: left; font-size: 10px; }
        td { padding: 6px; border-bottom: 1px solid #e2e8f0; }
    </style>
</head>
<body>
    <h1>MotorSpare — Riwayat Barang Keluar</h1>
    <p class="meta">Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Sparepart</th>
                <th>Jumlah</th>
                <th>Oleh</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stockOuts as $row)
            <tr>
                <td>{{ $row->tanggal->format('d/m/Y') }}</td>
                <td>{{ $row->sparepart->kode }} — {{ $row->sparepart->nama }}</td>
                <td>-{{ $row->jumlah }}</td>
                <td>{{ $row->user->name }}</td>
            </tr>
            @empty
            <tr><td colspan="4">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
