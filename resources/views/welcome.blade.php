<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'KITARA') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-white text-slate-900 antialiased">
        <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:rounded focus:bg-slate-900 focus:px-4 focus:py-2 focus:text-white">
            Lewati ke konten utama
        </a>

        <main id="main-content" class="mx-auto flex min-h-screen max-w-2xl flex-col justify-center gap-4 px-6">
            <h1 class="text-3xl font-bold">KITARA</h1>
            <p class="text-lg text-slate-700">
                Platform kerja inklusif yang menghubungkan penyandang disabilitas dengan pekerjaan dan pelatihan yang sesuai.
            </p>
            <p class="text-sm text-slate-600">Fondasi aplikasi sedang disiapkan.</p>
        </main>
    </body>
</html>
