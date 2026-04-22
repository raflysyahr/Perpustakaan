<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan User</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        h1 { font-size: 18px; text-align: center; margin-bottom: 5px; }
        .subtitle { text-align: center; color: #666; margin-bottom: 20px; }
        .filters { background: #f5f5f5; padding: 10px; margin-bottom: 20px; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #2c3e50; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .role { padding: 3px 8px; border-radius: 3px; font-size: 10px; }
        .role-admin { background: #9b59b6; color: white; }
        .role-user { background: #3498db; color: white; }
        .verified { color: #27ae60; }
        .unverified { color: #e74c3c; }
        .footer { text-align: center; font-size: 10px; color: #666; margin-top: 30px; }
        .header { display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px; }
        .logo { font-weight: bold; font-size: 14px; }
        .date { font-size: 10px; color: #666; text-align: right; }
        .summary { background: #f5f5f5; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .summary-grid { display: flex; gap: 30px; }
        .summary-item { text-align: center; }
        .summary-value { font-size: 18px; font-weight: bold; }
        .summary-label { font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">📚 PERPUSTAKAAN<br>Laporan User</div>
        <div class="date">
            Dicetak: {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>

    <div class="summary">
        <div class="summary-grid">
            <div class="summary-item">
                <div class="summary-value">{{ $totalUsers }}</div>
                <div class="summary-label">TOTAL USER</div>
            </div>
            <div class="summary-item">
                <div class="summary-value" style="color: #27ae60;">{{ $verifiedUsers }}</div>
                <div class="summary-label">TERVERIFIKASI</div>
            </div>
            <div class="summary-item">
                <div class="summary-value" style="color: #9b59b6;">{{ $adminUsers }}</div>
                <div class="summary-label">ADMIN</div>
            </div>
        </div>
    </div>

    @if(isset($filters['role']) || isset($filters['verified']))
        <div class="filters">
            <strong>Filter:</strong>
            @if(isset($filters['role'])) Role = {{ ucfirst($filters['role']) }} @endif
            @if(isset($filters['verified'])) Verifikasi = {{ $filters['verified'] }} @endif
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Verifikasi</th>
                <th>Tanggal Daftar</th>
                <th>Terakhir Login</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $i => $user)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="role role-{{ $user->role }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td class="{{ $user->email_verified_at ? 'verified' : 'unverified' }}">
                        {{ $user->email_verified_at ? '✓ Terverifikasi' : '✗ Belum' }}
                    </td>
                    <td>{{ $user->created_at->format('d/m/Y') }}</td>
                    <td>{{ $user->last_login_at ? $user->last_login_at->format('d/m/Y H:i') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada data user</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p style="text-align: right; font-weight: bold;">
        Total: {{ $users->count() }} user
    </p>

    <div class="footer">
        Laporan ini dicetak secara otomatis dari sistem Perpustakaan
    </div>
</body>
</html>