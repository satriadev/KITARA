<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'KITARA') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-surface font-sans text-ink antialiased">
        <main id="main-content" class="mx-auto flex min-h-screen max-w-2xl flex-col items-center justify-center gap-4 px-6 text-center">
            <img src="{{ asset('images/brand/logo_txt_down.svg') }}" alt="" class="h-40 w-auto">
            <h1 class="text-3xl font-bold">KITARA</h1>
            <p class="text-lg text-ink-muted">
                Platform kerja inklusif yang menghubungkan penyandang disabilitas dengan pekerjaan dan pelatihan yang sesuai.
            </p>
            <p class="text-sm text-ink-muted">Fondasi aplikasi sedang disiapkan.</p>
        </main>
    </body>
</html>
