<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Painel') · {{ config('app.name') }}</title>
        <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-zinc-50 text-zinc-950 antialiased">
        <header class="border-b border-zinc-200 bg-white">
            <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-5 py-4 sm:px-8">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 font-semibold">
                    <img src="{{ asset('images/logo.jpg') }}" alt="" class="h-12 w-12 object-contain" width="48" height="48">
                    Painel MK Cortinas
                </a>
                <nav aria-label="Navegação administrativa" class="flex flex-wrap items-center gap-4 text-sm font-medium">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-brand">Início</a>
                    <a href="{{ route('admin.models.index') }}" class="hover:text-brand">Modelos</a>
                    <a href="{{ route('admin.products.index') }}" class="hover:text-brand">Produtos</a>
                    <a href="{{ route('admin.quotes.index') }}" class="font-semibold text-brand hover:underline">Orçamentos</a>
                    <a href="{{ route('admin.commercial.index') }}" class="hover:text-brand">Configurações comerciais</a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg border border-zinc-300 px-3 py-2 hover:border-brand hover:text-brand">Sair</button>
                    </form>
                </nav>
            </div>
        </header>
        <main class="mx-auto flex max-w-6xl flex-col gap-7 px-5 py-8 sm:px-8 sm:py-10">
            @if (session('status'))
                <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-900">
                    <p class="font-semibold">Revise os campos informados:</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
    </body>
</html>
