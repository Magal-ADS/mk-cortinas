<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ config('app.name') }} — cortinas e enxovais com uma experiência de orçamento clara e personalizada.">
        <title>{{ config('app.name') }}</title>
        <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-white text-zinc-950 antialiased">
        <header class="mx-auto flex w-full max-w-5xl justify-end px-6 pt-6">
            <a href="{{ route('login') }}" class="inline-flex items-center rounded-lg border border-zinc-200 px-3 py-2 text-xs font-medium text-zinc-600 transition hover:border-zinc-300 hover:text-zinc-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Área do admin</a>
        </header>
        <main class="mx-auto flex w-full max-w-5xl flex-col items-center justify-center gap-8 px-6 py-14 text-center sm:gap-10">
            <img src="{{ asset('images/logo.jpg') }}" alt="MK Cortinas &amp; Enxovais" class="h-44 w-44 object-contain sm:h-52 sm:w-52" width="208" height="208">
            <div class="flex max-w-2xl flex-col items-center gap-5">
                <p class="text-sm font-semibold uppercase tracking-[0.22em] text-brand">Sua casa, do seu jeito</p>
                <h1 class="text-4xl font-semibold tracking-tight text-zinc-950 sm:text-6xl">Cortinas escolhidas com clareza e confiança.</h1>
                <p class="max-w-xl text-lg leading-8 text-zinc-600">Explore os modelos disponíveis, informe as medidas e veja cada item do orçamento com clareza.</p>
            </div>
            <div class="h-1 w-20 rounded-full bg-brand" aria-hidden="true"></div>
            <section class="w-full pt-4 text-left" aria-labelledby="catalog-title">
                <div class="mb-6 flex flex-col gap-2">
                    <h2 id="catalog-title" class="text-2xl font-semibold tracking-tight">Cortinas disponíveis</h2>
                    <p class="text-sm text-zinc-600">Escolha um modelo e personalize sua simulação.</p>
                </div>
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse ($products as $product)
                        <article class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm">
                            @if ($product->images->isNotEmpty() || $product->image_path)
                                <img src="{{ asset('storage/'.($product->images->first()?->path ?? $product->image_path)) }}" alt="{{ $product->images->first()?->alt_text ?: $product->name }}" class="aspect-[4/3] w-full object-cover">
                            @else
                                <div class="flex aspect-[4/3] items-center justify-center bg-zinc-100 px-5 text-center text-sm text-zinc-500">Imagem do produto ainda não cadastrada</div>
                            @endif
                            <div class="flex flex-col gap-3 p-5">
                                <p class="text-xs font-semibold uppercase tracking-widest text-brand">{{ $product->curtainModel->name }}</p>
                                <h3 class="text-xl font-semibold">{{ $product->name }}</h3>
                                <p class="line-clamp-3 text-sm leading-6 text-zinc-600">{{ $product->description }}</p>
                                <a href="{{ route('products.show', $product) }}" class="mt-2 inline-flex w-fit rounded-lg bg-brand px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Personalizar e simular</a>
                            </div>
                        </article>
                    @empty
                        <p class="rounded-2xl border border-zinc-200 bg-zinc-50 p-6 text-zinc-600 sm:col-span-2 lg:col-span-3">O catálogo está sendo preparado. Volte em breve para conferir os modelos.</p>
                    @endforelse
                </div>
            </section>
        </main>
    </body>
</html>
