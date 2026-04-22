@if(config('asset.mode') === 'online')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@else
    <script src="{{ asset('build/assets/chart.umd.min.js') }}"></script>
@endif
