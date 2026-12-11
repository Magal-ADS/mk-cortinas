<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ config('app.name') }} — projeto em construção.">
        <title>{{ config('app.name') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-stone-50 text-stone-900 antialiased">
        <main class="mx-auto flex min-h-screen max-w-3xl flex-col justify-center px-6 py-20">
            <p class="mb-5 text-sm font-semibold uppercase tracking-[0.24em] text-amber-700">{{ config('app.name') }}</p>
            <h1 class="max-w-2xl text-4xl font-semibold tracking-tight sm:text-6xl">Uma nova experiência está tomando forma.</h1>
            <p class="mt-6 max-w-xl text-lg leading-8 text-stone-600">A estrutura inicial do projeto está pronta. O conteúdo e as funcionalidades serão definidos nas próximas etapas.</p>
            <div class="mt-12 h-1 w-20 rounded-full bg-amber-700"></div>
        </main>
    </body>
</html>
