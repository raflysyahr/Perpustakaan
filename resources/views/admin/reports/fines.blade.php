<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Denda</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        h1 { font-size: 18px; text-align: center; margin-bottom: 5px; }
        .subtitle { text-align: center; color: #666; margin-bottom: 20px; }
        .filters { background: #f5f5f5; padding: 10px; margin-bottom: 20px; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #2c3e50; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .paid { background: #27ae60; color: white; padding: 3px 8px; border-radius: 3px; font-size: 10px; }
        .unpaid { background: #e74c3c; color: white; padding: 3px 8px; border-radius: 3px; font-size: 10px; }
        .footer { text-align: center; font-size: 10px; color: #666; margin-top: 30px; }
        .header { display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px; }
        .logo { font-weight: bold; font-size: 14px; }
        .date { font-size: 10px; color: #666; text-align: right; }
        .summary { background: #f5f5f5; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .summary-grid { display: flex; gap: 30px; }
        .summary-item { text-align: center; }
        .summary-value { font-size: 18px; font-weight: bold; }
        .summary-label { font-size: 10px; color: #666; }
        .total { color: #2c3e50; }
        .paid-color { color: #27ae60; }
        .unpaid-color { color: #e74c3c; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">📚 PERPUSTAKAAN<br>Laporan Denda</div>
        <div class="date">
            Dicetak: {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>

    <div class="summary">
        <div class="summary-grid">
            <div class="summary-item">
                <div class="summary-value total">Rp {{ number_format($totalFines, 0, ',', '.') }}</div>
                <div class="summary-label">TOTAL DENDA</div>
            </div>
            <div class="summary-item">
                <div class="summary-value paid-color">Rp {{ number_format($paidFines, 0, ',', '.') }}</div>
                <div class="summary-label">SUDAH DIBAYAR</div>
            </div>
            <div class="summary-item">
                <div class="summary-value unpaid-color">Rp {{ number_format($unpaidFines, 0, ',', '.') }}</div>
                <div class="summary-label">BELUM DIBAYAR</div>
            </div>
        </div>
    </div>

    @if(isset($filters['paid']) || isset($filters['date_from']))
        <div class="filters">
            <strong>Filter:</strong>
            @if(isset($filters['paid'])) Status = {{ $filters['paid'] === 'paid' ? 'Sudah Dibayar' : 'Belum Dibayar' }} @endif
            @if(isset($filters['date_from']) && isset($filters['date_to']))
                Periode: {{ $filters['date_from'] }} - {{ $filters['date_to'] }}
            @endif
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>User</th>
                <th>Email</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Jumlah Denda</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($fines as $i => $fine)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $fine->user->name }}</td>
                    <td>{{ $fine->user->email }}</td>
                    <td>{{ $fine->book->title }}</td>
                    <td>{{ $fine->loan_date->format('d/m/Y') }}</td>
                    <td>{{ $fine->return_date ? $fine->return_date->format('d/m/Y') : '-' }}</td>
                    <td>Rp {{ number_format($fine->fine_amount, 0, ',', '.') }}</td>
                    <td>
                        @if($fine->fine_paid)
                            <span class="paid">Lunas</span>
                        @else
                            <span class="unpaid">Belum</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">Tidak ada data denda</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p style="text-align: right; font-weight: bold;">
        Total: {{ $fines->count() }} transaksi denda
    </p>

    <div class="footer">
        Laporan ini dicetak secara otomatis dari sistem Perpustakaan
    </div>
</body>
</html>