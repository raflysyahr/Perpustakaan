<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Buku</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        h1 { font-size: 18px; text-align: center; margin-bottom: 5px; }
        .subtitle { text-align: center; color: #666; margin-bottom: 20px; }
        .filters { background: #f5f5f5; padding: 10px; margin-bottom: 20px; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #2c3e50; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .risk { padding: 3px 8px; border-radius: 3px; font-size: 10px; }
        .risk-low { background: #27ae60; color: white; }
        .risk-medium { background: #f39c12; color: white; }
        .risk-high { background: #e74c3c; color: white; }
        .available { color: #27ae60; }
        .unavailable { color: #e74c3c; }
        .footer { text-align: center; font-size: 10px; color: #666; margin-top: 30px; }
        .header { display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px; }
        .logo { font-weight: bold; font-size: 14px; }
        .date { font-size: 10px; color: #666; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">📚 PERPUSTAKAAN<br>Laporan Buku</div>
        <div class="date">
            Dicetak: {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>

    @if(isset($filters['risk']) || isset($filters['category']))
        <div class="filters">
            <strong>Filter:</strong>
            @if(isset($filters['risk'])) Resiko = {{ ucfirst($filters['risk']) }} @endif
            @if(isset($filters['category'])) Kategori = {{ $filters['category'] }} @endif
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>ISBN</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Tersedia</th>
                <th>Resiko</th>
                <th>Denda/Hari</th>
            </tr>
        </thead>
        <tbody>
            @forelse($books as $i => $book)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->isbn ?? '-' }}</td>
                    <td>{{ $book->author->name ?? '-' }}</td>
                    <td>{{ $book->publisher->name ?? '-' }}</td>
                    <td>{{ $book->category->name ?? '-' }}</td>
                    <td>{{ $book->stock }}</td>
                    <td class="{{ $book->available_stock > 0 ? 'available' : 'unavailable' }}">
                        {{ $book->available_stock }}
                    </td>
                    <td>
                        <span class="risk risk-{{ $book->risk_level }}">
                            {{ $book->risk_label }}
                        </span>
                    </td>
                    <td>Rp {{ number_format($book->late_fee_per_day, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" style="text-align: center;">Tidak ada data buku</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p style="text-align: right; font-weight: bold;">
        Total: {{ $books->count() }} buku
    </p>

    <div class="footer">
        Laporan ini dicetak secara otomatis dari sistem Perpustakaan
    </div>
</body>
</html>