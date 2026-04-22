@if(config('asset.mode') === 'online')
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
@else
    <script src="{{ asset('build/assets/alpinejs.min.js') }}"></script>
@endif
