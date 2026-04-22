<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Peminjaman</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        h1 { font-size: 18px; text-align: center; margin-bottom: 5px; }
        .subtitle { text-align: center; color: #666; margin-bottom: 20px; }
        .filters { background: #f5f5f5; padding: 10px; margin-bottom: 20px; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #2c3e50; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .status { padding: 3px 8px; border-radius: 3px; font-size: 10px; }
        .status-pending { background: #f39c12; color: white; }
        .status-active { background: #3498db; color: white; }
        .status-overdue { background: #e74c3c; color: white; }
        .status-returned { background: #27ae60; color: white; }
        .footer { text-align: center; font-size: 10px; color: #666; margin-top: 30px; }
        .header { display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px; }
        .logo { font-weight: bold; font-size: 14px; }
        .date { font-size: 10px; color: #666; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">📚 PERPUSTAKAAN<br>Laporan Peminjaman</div>
        <div class="date">
           Dicetak: {{ now()->format('d/m/Y H:i') }}<br>
           @if(isset($filters['date_from']) && isset($filters['date_to']))
                Periode: {{ $filters['date_from'] }} - {{ $filters['date_to'] }}
            @else
                Semua Data
            @endif
        </div>
    </div>

    @if(isset($filters['status']) && $filters['status'] !== 'all')
        <div class="filters">
            <strong>Filter:</strong> Status = {{ ucfirst($filters['status']) }}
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
                <th>Jatuh Tempo</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($loans as $i => $loan)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $loan->user->name }}</td>
                    <td>{{ $loan->user->email }}</td>
                    <td>{{ $loan->book->title }}</td>
                    <td>{{ $loan->loan_date->format('d/m/Y') }}</td>
                    <td>{{ $loan->due_date->format('d/m/Y') }}</td>
                    <td>{{ $loan->return_date ? $loan->return_date->format('d/m/Y') : '-' }}</td>
                    <td>
                        <span class="status status-{{ $loan->status }}">
                            @switch($loan->status)
                                @case('pending') Menunggu @break
                                @case('active') Aktif @break
                                @case('overdue') Terlambat @break
                                @case('returned') Dikembalikan @break
                                @case('cancelled') Dibatalkan @break
                            @endswitch
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">Tidak ada data peminjaman</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p style="text-align: right; font-weight: bold;">
        Total: {{ $loans->count() }} peminjaman
    </p>

    <div class="footer">
        Laporan ini dicetak secara otomatis dari sistem Perpustakaan
    </div>
</body>
</html>