<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ config('app.name') }} — cortinas e enxovais com uma experiência de orçamento clara e personalizada.">
        <title>{{ config('app.name') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-white text-zinc-950 antialiased">
        <main class="mx-auto flex min-h-screen max-w-4xl flex-col items-center justify-center gap-8 px-6 py-14 text-center sm:gap-10">
            <img src="{{ asset('images/logo.jpg') }}" alt="MK Cortinas &amp; Enxovais" class="h-44 w-44 object-contain sm:h-52 sm:w-52" width="208" height="208">
            <div class="flex max-w-2xl flex-col items-center gap-5">
                <p class="text-sm font-semibold uppercase tracking-[0.22em] text-brand">Sua casa, do seu jeito</p>
                <h1 class="text-4xl font-semibold tracking-tight text-zinc-950 sm:text-6xl">Cortinas escolhidas com clareza e confiança.</h1>
                <p class="max-w-xl text-lg leading-8 text-zinc-600">Em breve, você poderá explorar nossos modelos, personalizar medidas e entender cada item do seu orçamento.</p>
            </div>
            <div class="h-1 w-20 rounded-full bg-brand" aria-hidden="true"></div>
        </main>
    </body>
</html>
