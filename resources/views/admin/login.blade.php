<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Entrar no painel · {{ config('app.name') }}</title>
        <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-zinc-50 text-zinc-950 antialiased">
        <main class="mx-auto flex min-h-screen max-w-md flex-col justify-center gap-7 px-5 py-12">
            <a href="{{ route('home') }}" class="w-fit rounded-lg focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
                <img src="{{ asset('images/logo.jpg') }}" alt="MK Cortinas &amp; Enxovais" class="h-24 w-24 object-contain" width="96" height="96">
            </a>
            <div class="flex flex-col gap-2">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-brand">Área administrativa</p>
                <h1 class="text-3xl font-semibold tracking-tight">Entre na sua conta</h1>
                <p class="text-sm leading-6 text-zinc-600">Acesso restrito à equipe da loja.</p>
            </div>
            <form method="POST" action="{{ route('admin.login.store') }}" class="flex flex-col gap-5 rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm">
                @csrf
                <label for="email" class="flex flex-col gap-2 text-sm font-medium">
                    E-mail
                    <input id="email" name="email" type="email" autocomplete="username" required value="{{ old('email') }}" class="rounded-lg border border-zinc-300 px-3 py-3 text-base focus:border-brand focus:outline-none">
                    @error('email') <span class="text-sm font-normal text-brand">{{ $message }}</span> @enderror
                </label>
                <label for="password" class="flex flex-col gap-2 text-sm font-medium">
                    Senha
                    <input id="password" name="password" type="password" autocomplete="current-password" required class="rounded-lg border border-zinc-300 px-3 py-3 text-base focus:border-brand focus:outline-none">
                    @error('password') <span class="text-sm font-normal text-brand">{{ $message }}</span> @enderror
                </label>
                <button type="submit" class="rounded-lg bg-brand px-4 py-3 font-semibold text-white transition hover:bg-red-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Entrar no painel</button>
            </form>
        </main>
    </body>
</html>
