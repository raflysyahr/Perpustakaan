@if(config('asset.mode') === 'online')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
@else
    <link rel="preconnect" href="{{ asset('build/assets/fonts/') }}">
    <link href="{{ asset('build/assets/fonts/dmsans-playfair.css') }}" rel="stylesheet">
@endif
