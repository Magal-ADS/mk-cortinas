<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $product->name }} · {{ config('app.name') }}</title>
        <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
        @vite(['resources/css/app.css', 'resources/js/quote.js'])
    </head>
    <body class="min-h-screen bg-zinc-50 text-zinc-950 antialiased">
        <div class="mx-auto max-w-6xl px-5 py-8 sm:px-8">
            <header class="mb-8 flex items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 text-sm font-semibold text-zinc-700 hover:text-brand">
                    <img src="{{ asset('images/logo.jpg') }}" alt="" class="h-12 w-12 rounded-full object-contain" width="48" height="48">
                    <span>Voltar ao catálogo</span>
                </a>
                <span class="text-xs font-semibold uppercase tracking-widest text-brand">Simulação</span>
            </header>

            <main class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_minmax(320px,420px)] lg:items-start">
                <div class="flex flex-col gap-6">
                    @if ($product->images->isNotEmpty() || $product->image_path)
                        <img data-product-gallery-main src="{{ asset('storage/'.($product->images->first()?->path ?? $product->image_path)) }}" alt="{{ $product->images->first()?->alt_text ?: $product->name }}" class="aspect-[4/3] w-full rounded-2xl object-cover">
                    @else
                        <div class="flex aspect-[4/3] items-center justify-center rounded-2xl bg-zinc-200 p-8 text-center text-zinc-600">A foto deste produto será cadastrada pela loja.</div>
                    @endif
                    @if ($product->images->count() > 1)
                        <div class="grid grid-cols-3 gap-3" role="group" aria-label="Fotos de {{ $product->name }}">
                            @foreach ($product->images as $image)
                                <button type="button" data-product-gallery-thumb data-gallery-alt="{{ $image->alt_text ?: $product->name }}" aria-label="Mostrar foto {{ $loop->iteration }} de {{ $product->name }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" class="overflow-hidden rounded-lg transition hover:ring-2 hover:ring-brand/50 hover:ring-offset-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand {{ $loop->first ? 'ring-2 ring-brand ring-offset-2' : '' }}">
                                    <img src="{{ asset('storage/'.$image->path) }}" alt="" class="aspect-square w-full object-cover">
                                </button>
                            @endforeach
                        </div>
                        <p class="text-xs text-zinc-500">Selecione uma foto para vê-la em destaque.</p>
                    @endif
                    <div class="flex flex-col gap-3">
                        <p class="text-sm font-semibold uppercase tracking-widest text-brand">{{ $product->curtainModel->name }}</p>
                        <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">{{ $product->name }}</h1>
                        <p class="leading-7 text-zinc-600">{{ $product->description }}</p>
                    </div>
                </div>

                <div class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm sm:p-7">
                    <div class="mb-6 flex flex-col gap-2">
                        <h2 class="text-xl font-semibold">Personalize seu orçamento</h2>
                        <p class="text-sm text-zinc-600">{{ $product->pricing_method === \App\Enums\PricingMethod::CustomCurtain ? 'Escolha os detalhes da sua cortina. A instalação está inclusa no total.' : 'Preço base: '.$product->pricing_method->label().'. Valores em reais.' }}</p>
                    </div>
                    <form id="quote-form" action="{{ route('quotes.calculate', $product) }}" class="flex flex-col gap-5">
                        <label class="flex flex-col gap-2 text-sm font-medium" for="color_id">
                            Cor
                            <select id="color_id" name="color_id" required class="rounded-lg border border-zinc-300 bg-white px-3 py-3 text-base focus:border-brand focus:outline-none">
                                @foreach ($product->colors as $color)
                                    <option value="{{ $color->id }}">{{ $color->name }}</option>
                                @endforeach
                            </select>
                        </label>
                        @if ($product->pricing_method === \App\Enums\PricingMethod::CustomCurtain)
                            <label class="flex flex-col gap-2 text-sm font-medium">Tecido e forro
                                <select name="material_combination_id" class="rounded-lg border border-zinc-300 bg-white px-3 py-3 text-base">
                                    <option value="">Selecione ou peça confirmação à loja</option>
                                    @foreach ($product->curtainPricingProfile?->materialCombinations ?? [] as $combination)
                                        @if ($combination->fabric?->is_active && ($combination->lining_id === null || $combination->lining?->is_active))
                                            <option value="{{ $combination->id }}">{{ $combination->fabric->name }}{{ $combination->lining ? ' + '.$combination->lining->name : '' }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </label>
                            <label class="flex flex-col gap-2 text-sm font-medium">Franzimento
                                <select name="pleat_option_id" class="rounded-lg border border-zinc-300 bg-white px-3 py-3 text-base">
                                    <option value="">Selecione ou peça confirmação à loja</option>
                                    @foreach ($product->curtainPricingProfile?->pleatOptions ?? [] as $option)
                                        <option value="{{ $option->id }}">{{ $option->name }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="flex flex-col gap-2 text-sm font-medium">Varão
                                <select name="rod_option_id" class="rounded-lg border border-zinc-300 bg-white px-3 py-3 text-base">
                                    <option value="">Selecione ou peça confirmação à loja</option>
                                    @foreach ($product->curtainPricingProfile?->rodOptions ?? [] as $rod)
                                        <option value="{{ $rod->id }}">{{ $rod->name }}</option>
                                    @endforeach
                                </select>
                            </label>
                        @endif
                        <div class="grid grid-cols-2 gap-4">
                            <label class="flex flex-col gap-2 text-sm font-medium" for="width_cm">
                                Largura (cm)
                                <input id="width_cm" name="width_cm" type="number" inputmode="numeric" required min="{{ $product->min_width_cm }}" max="{{ $product->max_width_cm }}" value="{{ min(max(200, $product->min_width_cm), $product->max_width_cm) }}" class="w-full rounded-lg border border-zinc-300 px-3 py-3 text-base focus:border-brand focus:outline-none">
                                <span class="text-xs font-normal text-zinc-500">{{ $product->min_width_cm }} a {{ $product->max_width_cm }} cm</span>
                            </label>
                            <label class="flex flex-col gap-2 text-sm font-medium" for="height_cm">
                                Altura (cm)
                                <input id="height_cm" name="height_cm" type="number" inputmode="numeric" required min="{{ $product->min_height_cm }}" max="{{ $product->max_height_cm }}" value="{{ min(max(100, $product->min_height_cm), $product->max_height_cm) }}" class="w-full rounded-lg border border-zinc-300 px-3 py-3 text-base focus:border-brand focus:outline-none">
                                <span class="text-xs font-normal text-zinc-500">{{ $product->min_height_cm }} a {{ $product->max_height_cm }} cm</span>
                            </label>
                        </div>
                        @if ($product->pricing_method !== \App\Enums\PricingMethod::CustomCurtain && $product->installation_price_cents !== null)
                            <label class="flex items-start gap-3 text-sm text-zinc-700">
                                <input type="checkbox" name="include_installation" value="1" checked class="mt-0.5 h-4 w-4 accent-brand">
                                Incluir instalação na simulação
                            </label>
                        @endif
                        @if ($product->pricing_method !== \App\Enums\PricingMethod::CustomCurtain && $product->technical_visit_price_cents !== null)
                            <label class="flex items-start gap-3 text-sm text-zinc-700">
                                <input type="checkbox" name="include_technical_visit" value="1" checked class="mt-0.5 h-4 w-4 accent-brand">
                                Incluir visita técnica na simulação
                            </label>
                        @endif
                    </form>

                    <section class="mt-7 border-t border-zinc-200 pt-6" aria-labelledby="quote-title">
                        <h2 id="quote-title" class="text-lg font-semibold">Resumo do orçamento</h2>
                        <p id="quote-status" role="status" aria-live="polite" class="mt-2 text-sm text-zinc-600">Calculando...</p>
                        <ul id="quote-items" class="mt-4 flex flex-col gap-3 text-sm"></ul>
                        <div class="mt-5 flex items-center justify-between border-t border-zinc-200 pt-4 text-lg font-bold">
                            <span>Total estimado</span>
                            <span id="quote-total">—</span>
                        </div>
                    </section>
                    <p class="mt-5 text-xs leading-5 text-zinc-500">Esta é uma simulação. Medidas, valores e condições de instalação precisam ser confirmados pela loja.</p>
                </div>
            </main>
        </div>
    </body>
</html>
