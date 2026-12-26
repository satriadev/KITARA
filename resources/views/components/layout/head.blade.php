@props([
    'title' => null,
    'description' => null,
])
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#27449B">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title ? $title.' — KITARA' : 'KITARA' }}">
    @if ($description)
        <meta property="og:description" content="{{ $description }}">
    @endif
    <meta property="og:image" content="{{ asset('og-image.svg') }}">
    @if ($description)
        <meta name="description" content="{{ $description }}">
    @endif
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

    <title>{{ $title ? $title.' — KITARA' : 'KITARA' }}</title>

    <script>
        (() => {
            try {
                const size = localStorage.getItem('kitara-text-size');
                if (['md', 'lg', 'xl'].includes(size)) {
                    document.documentElement.dataset.textSize = size;
                }
                if (localStorage.getItem('kitara-contrast') === 'high') {
                    document.documentElement.dataset.contrast = 'high';
                }
            } catch {
                // Preferences are optional; defaults already set above.
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
