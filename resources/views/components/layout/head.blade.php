@props([
    'title' => null,
    'description' => null,
])
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @if ($description)
        <meta name="description" content="{{ $description }}">
    @endif
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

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
</head>
