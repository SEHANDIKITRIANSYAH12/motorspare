<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Stok — MotorSpare</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #333; }
        h1 { font-size: 16px; margin-bottom: 4px; }
        .meta { color: #666; margin-bottom: 20px; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #1e293b; color: white; padding: 8px 6px; text-align: left; font-size: 10px; }
        td { padding: 6px; border-bottom: 1px solid #e2e8f0; }
        tr:nth-child(even) { background: #f8fafc; }
        .low { color: #dc2626; font-weight: bold; }
    </style>
</head>
<body>
    <h1>MotorSpare — Laporan Data Stok Saat Ini</h1>
    <p class="meta">Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Supplier</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            @foreach($spareparts as $sp)
            <tr>
                <td>{{ $sp->kode }}</td>
                <td>{{ $sp->nama }}</td>
                <td>{{ $sp->category->nama }}</td>
                <td>{{ $sp->supplier->nama }}</td>
                <td>Rp {{ number_format($sp->harga, 0, ',', '.') }}</td>
                <td class="{{ $sp->stok <= 5 ? 'low' : '' }}">{{ $sp->stok }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
