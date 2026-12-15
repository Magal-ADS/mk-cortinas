@extends('admin.layout')
@section('title', $product->exists ? 'Editar produto' : 'Novo produto')
@section('content')
    <a href="{{ route('admin.products.index') }}" class="w-fit text-sm text-brand underline underline-offset-4">← Voltar aos produtos</a>
    <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-brand">Catálogo</p>
        <h1 class="mt-2 text-3xl font-semibold">{{ $product->exists ? 'Editar produto' : 'Novo produto' }}</h1>
        <p class="mt-2 text-sm text-zinc-600">O modo “Cortina sob medida” usa as <a href="{{ route('admin.commercial.index') }}" class="text-brand underline">configurações comerciais</a>. Enquanto faltarem dados válidos, a vitrine pedirá confirmação manual.</p>
    </div>
    <form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" class="flex flex-col gap-6 rounded-2xl border border-zinc-200 bg-white p-5 sm:p-7">
        @csrf
        @if ($product->exists) @method('PUT') @endif
        <div class="grid gap-5 sm:grid-cols-2">
            <label class="flex flex-col gap-2 text-sm font-medium">Modelo
                <select name="curtain_model_id" required class="rounded-lg border border-zinc-300 bg-white px-3 py-3 text-base">
                    <option value="">Selecione</option>
                    @foreach ($models as $model)
                        <option value="{{ $model->id }}" @selected(old('curtain_model_id', $product->curtain_model_id) == $model->id)>{{ $model->name }}{{ $model->is_active ? '' : ' (desativado)' }}</option>
                    @endforeach
                </select>
            </label>
            <label class="flex flex-col gap-2 text-sm font-medium">Nome
                <input name="name" required maxlength="255" value="{{ old('name', $product->name) }}" class="rounded-lg border border-zinc-300 px-3 py-3 text-base">
            </label>
        </div>
        <label class="flex flex-col gap-2 text-sm font-medium">Identificador da URL
            <input name="slug" maxlength="255" value="{{ old('slug', $product->slug) }}" placeholder="Gerado a partir do nome se vazio" class="rounded-lg border border-zinc-300 px-3 py-3 text-base">
        </label>
        <label class="flex flex-col gap-2 text-sm font-medium">Descrição
            <textarea name="description" rows="4" maxlength="5000" class="rounded-lg border border-zinc-300 px-3 py-3 text-base">{{ old('description', $product->description) }}</textarea>
        </label>
        <div class="grid gap-5 sm:grid-cols-2">
            <label class="flex flex-col gap-2 text-sm font-medium">Forma de preço
                <select name="pricing_method" required class="rounded-lg border border-zinc-300 bg-white px-3 py-3 text-base">
                    @foreach ($pricingMethods as $method)
                        <option value="{{ $method->value }}" @selected(old('pricing_method', $product->pricing_method?->value) === $method->value)>{{ $method->label() }}</option>
                    @endforeach
                </select>
            </label>
            <label class="flex flex-col gap-2 text-sm font-medium">Preço base (R$)
                <input name="unit_price" type="number" inputmode="decimal" min="0" step="0.01" required value="{{ old('unit_price', $product->exists ? number_format($product->unit_price_cents / 100, 2, '.', '') : '') }}" class="rounded-lg border border-zinc-300 px-3 py-3 text-base">
            </label>
        </div>
        <fieldset class="grid gap-5 rounded-xl border border-zinc-200 p-4 sm:grid-cols-2">
            <legend class="px-1 text-sm font-semibold">Serviços opcionais (demonstração)</legend>
            <label class="flex flex-col gap-2 text-sm font-medium">Instalação (R$)
                <input name="installation_price" type="number" inputmode="decimal" min="0" step="0.01" value="{{ old('installation_price', $product->installation_price_cents === null ? '' : number_format($product->installation_price_cents / 100, 2, '.', '')) }}" placeholder="Sem valor cadastrado" class="rounded-lg border border-zinc-300 px-3 py-3 text-base">
            </label>
            <label class="flex flex-col gap-2 text-sm font-medium">Visita técnica (R$)
                <input name="technical_visit_price" type="number" inputmode="decimal" min="0" step="0.01" value="{{ old('technical_visit_price', $product->technical_visit_price_cents === null ? '' : number_format($product->technical_visit_price_cents / 100, 2, '.', '')) }}" placeholder="Sem valor cadastrado" class="rounded-lg border border-zinc-300 px-3 py-3 text-base">
            </label>
            <p class="text-xs leading-5 text-zinc-600 sm:col-span-2">Deixe em branco para não oferecer o serviço na simulação. Use 0 para oferecer sem cobrança. Os valores são configurados por produto até a loja definir a política final.</p>
        </fieldset>
        <fieldset class="grid gap-5 rounded-xl border border-zinc-200 p-4 sm:grid-cols-2">
            <legend class="px-1 text-sm font-semibold">Medidas aceitas (cm)</legend>
            <label class="flex flex-col gap-2 text-sm font-medium">Largura mínima
                <input name="min_width_cm" type="number" min="1" max="10000" required value="{{ old('min_width_cm', $product->min_width_cm ?? 80) }}" class="rounded-lg border border-zinc-300 px-3 py-3 text-base">
            </label>
            <label class="flex flex-col gap-2 text-sm font-medium">Largura máxima
                <input name="max_width_cm" type="number" min="1" max="10000" required value="{{ old('max_width_cm', $product->max_width_cm ?? 500) }}" class="rounded-lg border border-zinc-300 px-3 py-3 text-base">
            </label>
            <label class="flex flex-col gap-2 text-sm font-medium">Altura mínima
                <input name="min_height_cm" type="number" min="1" max="10000" required value="{{ old('min_height_cm', $product->min_height_cm ?? 100) }}" class="rounded-lg border border-zinc-300 px-3 py-3 text-base">
            </label>
            <label class="flex flex-col gap-2 text-sm font-medium">Altura máxima
                <input name="max_height_cm" type="number" min="1" max="10000" required value="{{ old('max_height_cm', $product->max_height_cm ?? 400) }}" class="rounded-lg border border-zinc-300 px-3 py-3 text-base">
            </label>
        </fieldset>
        <label class="flex items-center gap-3 text-sm font-medium">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->exists ? $product->is_active : false)) class="h-5 w-5 accent-brand"> Produto ativo
        </label>
        <p class="text-xs text-zinc-600">Produtos ativos só aparecem na vitrine quando o modelo também está ativo e há pelo menos uma cor ativa.</p>
        <button type="submit" class="w-fit rounded-lg bg-brand px-5 py-3 font-semibold text-white hover:bg-red-900">Salvar produto</button>
    </form>

    @if ($product->exists)
        <section class="flex flex-col gap-5" aria-labelledby="colors-title">
            <div>
                <h2 id="colors-title" class="text-2xl font-semibold">Cores</h2>
                <p class="mt-1 text-sm text-zinc-600">Cores desativadas deixam de aparecer para o cliente.</p>
            </div>
            <form method="POST" action="{{ route('admin.products.colors.store', $product) }}" class="grid gap-4 rounded-2xl border border-zinc-200 bg-white p-5 sm:grid-cols-[1fr_140px_auto] sm:items-end">
                @csrf
                <label class="flex flex-col gap-2 text-sm font-medium">Nova cor
                    <input name="name" required maxlength="255" placeholder="Ex.: Bege claro" class="rounded-lg border border-zinc-300 px-3 py-3 text-base">
                </label>
                <label class="flex flex-col gap-2 text-sm font-medium">Tom
                    <input name="hex_color" type="color" value="#c9b8a3" class="h-12 w-full rounded-lg border border-zinc-300 p-1">
                </label>
                <input type="hidden" name="is_active" value="1">
                <button type="submit" class="rounded-lg bg-brand px-4 py-3 text-sm font-semibold text-white hover:bg-red-900">Adicionar</button>
            </form>
            @foreach ($product->colors as $color)
                <form method="POST" action="{{ route('admin.products.colors.update', [$product, $color]) }}" class="flex flex-wrap items-end gap-4 rounded-xl border border-zinc-200 bg-white p-4">
                    @csrf @method('PUT')
                    <label class="flex min-w-48 flex-1 flex-col gap-2 text-sm font-medium">Nome
                        <input name="name" required maxlength="255" value="{{ $color->name }}" class="rounded-lg border border-zinc-300 px-3 py-2 text-base">
                    </label>
                    <label class="flex flex-col gap-2 text-sm font-medium">Tom
                        <input name="hex_color" type="color" value="{{ $color->hex_color }}" class="h-11 w-20 rounded-lg border border-zinc-300 p-1">
                    </label>
                    <label class="flex items-center gap-2 py-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked($color->is_active) class="h-5 w-5 accent-brand"> Ativa</label>
                    <button type="submit" class="rounded-lg border border-zinc-300 px-4 py-2 text-sm font-semibold hover:border-brand hover:text-brand">Salvar cor</button>
                </form>
            @endforeach
        </section>

        <section class="flex flex-col gap-5" aria-labelledby="images-title">
            <div>
                <h2 id="images-title" class="text-2xl font-semibold">Fotos do produto</h2>
                <p class="mt-1 text-sm text-zinc-600">Envie até 3 fotos por vez, em JPG, PNG ou WebP, com até 3 MB cada. Você pode escolher a foto principal após o envio.</p>
            </div>
            <form id="product-images-form" method="POST" action="{{ route('admin.products.images.store', $product) }}" enctype="multipart/form-data" class="flex flex-col gap-5 rounded-2xl border border-zinc-200 bg-white p-5">
                @csrf
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end">
                    <div class="min-w-0 flex-1">
                        <label for="product-images-input" class="mb-2 block text-sm font-medium">Selecionar fotos</label>
                        <input id="product-images-input" name="images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple required class="block w-full rounded-lg border border-zinc-300 bg-white px-3 py-3 text-sm">
                        <label id="product-images-picker" for="product-images-input" class="hidden cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed border-zinc-300 bg-zinc-50 px-5 py-7 text-center transition hover:border-brand hover:bg-red-50 peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-brand">
                            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-8 w-8 text-brand"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0 4 4m-4-4L8 8M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"/></svg>
                            <span id="product-images-picker-label" class="font-semibold text-zinc-900">Escolher fotos</span>
                            <span class="text-xs text-zinc-500">JPG, PNG ou WebP · até 3 MB cada</span>
                        </label>
                        <p id="product-images-status" role="status" aria-live="polite" class="mt-2 text-sm text-zinc-600">Nenhuma foto selecionada.</p>
                        <p id="product-images-error" role="alert" class="mt-2 hidden text-sm font-medium text-brand"></p>
                    </div>
                    <button id="product-images-submit" type="submit" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-lg bg-brand px-5 py-3 text-sm font-semibold text-white hover:bg-red-900 disabled:cursor-not-allowed disabled:bg-zinc-400">
                        <svg id="product-images-spinner" aria-hidden="true" viewBox="0 0 24 24" fill="none" class="hidden h-4 w-4 animate-spin"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".4" stroke-width="3"/><path d="M12 3a9 9 0 0 1 9 9" stroke="currentColor" stroke-linecap="round" stroke-width="3"/></svg>
                        <span id="product-images-submit-label">Enviar fotos</span>
                    </button>
                </div>
                <ul id="product-images-preview" aria-label="Prévia das fotos selecionadas" class="hidden grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3"></ul>
                <template id="product-image-preview-template">
                    <li class="flex min-w-0 items-center gap-3 rounded-xl border border-zinc-200 bg-zinc-50 p-3">
                        <img data-preview-image alt="" class="hidden h-16 w-16 shrink-0 rounded-lg object-cover">
                        <div data-preview-placeholder aria-hidden="true" class="flex h-16 w-16 shrink-0 items-center justify-center rounded-lg bg-zinc-200 text-xs font-semibold text-zinc-600">Foto</div>
                        <div class="min-w-0 flex-1">
                            <p data-preview-name class="truncate text-sm font-semibold text-zinc-900"></p>
                            <p data-preview-size class="text-xs text-zinc-600"></p>
                            <p data-preview-state class="mt-1 text-xs font-medium"></p>
                        </div>
                    </li>
                </template>
            </form>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($product->images as $image)
                    <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white">
                        <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $image->alt_text ?: $product->name }}" class="aspect-[4/3] w-full object-cover">
                        <div class="flex flex-wrap items-center gap-2 p-3">
                            @if ($loop->first)
                                <span class="text-xs font-semibold text-brand">Foto principal</span>
                            @else
                                <form method="POST" action="{{ route('admin.products.images.update', [$product, $image]) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="text-xs font-semibold text-brand underline">Tornar principal</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('admin.products.images.destroy', [$product, $image]) }}" class="ml-auto">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-zinc-700 underline">Remover</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
    @if ($product->exists) @vite('resources/js/admin-images.js') @endif
@endsection
