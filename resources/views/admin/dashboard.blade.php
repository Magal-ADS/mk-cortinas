<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Painel · {{ config('app.name') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-zinc-50 text-zinc-950 antialiased">
        <header class="border-b border-zinc-200 bg-white">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-5 py-4 sm:px-8">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 font-semibold">
                    <img src="{{ asset('images/logo.jpg') }}" alt="" class="h-12 w-12 object-contain" width="48" height="48">
                    Painel MK Cortinas
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg border border-zinc-300 px-4 py-2 text-sm font-medium hover:border-brand hover:text-brand">Sair</button>
                </form>
            </div>
        </header>
        <main class="mx-auto flex max-w-6xl flex-col gap-8 px-5 py-10 sm:px-8">
            <div class="flex flex-col gap-2">
                <p class="text-sm font-semibold uppercase tracking-widest text-brand">Área administrativa</p>
                <h1 class="text-3xl font-semibold tracking-tight">Olá, {{ auth()->user()->name }}</h1>
                <p class="text-zinc-600">Este painel é a base para o cadastro do catálogo e das regras comerciais nas próximas etapas.</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm">
                    <p class="text-sm text-zinc-600">Produtos cadastrados</p>
                    <p class="mt-2 text-4xl font-semibold">{{ $productCount }}</p>
                </div>
                <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm">
                    <p class="text-sm text-zinc-600">Produtos ativos na vitrine</p>
                    <p class="mt-2 text-4xl font-semibold">{{ $activeProductCount }}</p>
                </div>
            </div>
            <a href="{{ route('home') }}" class="w-fit text-sm font-semibold text-brand underline underline-offset-4">Ver vitrine pública</a>
        </main>
    </body>
</html>
