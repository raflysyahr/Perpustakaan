# Bug #7: Missing Chart.js Import in Admin Dashboard

## Severity: MEDIUM

## Location
- File: `resources/views/admin/dashboard.blade.php`
- Lines: 222-293

## Description
File Blade menggunakan `Chart` class (Chart.js) tetapi library Chart.js tidak di-import/disertakan di layout atau di file ini.

## Current Code (lines 234-268)
```javascript
const trendChart = new Chart(trendCtx, {
    type: 'line',
    data: {
        labels: monthlyLabels,
        datasets: [{
            label: 'Peminjaman',
            data: monthlyValues,
            // ...
        }]
    },
    // ...
});
```

## Impact
Chart tidak akan tampil, JavaScript error: `Chart is not defined`

## Suggested Fix
Tambahkan script Chart.js di `resources/views/layouts/app.blade.php` atau di dalam dashboard:

```blade
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@endpush
```

Atau gunakan @once directive:
```blade
@once
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@endpush
@endonce
```
