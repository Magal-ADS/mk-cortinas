@extends('admin.layout')
@section('title', 'Montar orçamento')
@section('content')
    <div class="flex flex-col gap-2">
        <p class="text-xs font-semibold uppercase tracking-widest text-brand">Atendimento da loja</p>
        <h1 class="text-3xl font-semibold">Montar orçamento</h1>
        <p class="text-sm text-zinc-600">Escolha a cortina, informe as medidas e veja uma prévia com os valores cadastrados. Esta tela não salva o orçamento.</p>
    </div>

    @if ($products->isEmpty())
        <div class="rounded-2xl border border-zinc-200 bg-white p-6 text-sm text-zinc-700">
            Ainda não há cortina sob medida cadastrada. <a href="{{ route('admin.products.create') }}" class="font-semibold text-brand underline">Cadastrar produto</a>
        </div>
    @else
        <form method="GET" action="{{ route('admin.quotes.index') }}" class="flex flex-wrap items-end gap-3 rounded-2xl border border-zinc-200 bg-white p-5">
            <label class="flex min-w-64 flex-1 flex-col gap-2 text-sm font-medium" for="product">
                Cortina
                <select id="product" name="product" class="rounded-lg border border-zinc-300 bg-white px-3 py-3 text-base">
                    @foreach ($products as $availableProduct)
                        <option value="{{ $availableProduct->slug }}" @selected($product?->is($availableProduct))>{{ $availableProduct->name }}{{ $availableProduct->is_active ? '' : ' · uso interno' }}</option>
                    @endforeach
                </select>
            </label>
            <button type="submit" class="rounded-lg border border-zinc-300 px-5 py-3 text-sm font-semibold hover:border-brand hover:text-brand">Escolher cortina</button>
        </form>

        @if ($product)
            <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(320px,420px)] lg:items-start">
                <form method="POST" action="{{ route('admin.quotes.calculate') }}" class="flex flex-col gap-5 rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm sm:p-6">
                    @csrf
                    @if ($errors->any())
                        <div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800">
                            <p class="font-semibold">Confira os dados informados:</p>
                            <ul class="mt-1 list-inside list-disc">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div>
                        <h2 class="text-xl font-semibold">Dados do orçamento</h2>
                        @unless ($product->is_active)
                            <p class="mt-1 text-sm text-amber-800">Esta cortina está em uso interno e ainda não aparece na vitrine.</p>
                        @endunless
                    </div>

                    <label class="flex flex-col gap-2 text-sm font-medium" for="material_combination_id">
                        Tecido e forro
                        <select id="material_combination_id" name="material_combination_id" required class="rounded-lg border border-zinc-300 bg-white px-3 py-3 text-base">
                            <option value="">Selecione</option>
                            @foreach ($product->curtainPricingProfile?->materialCombinations ?? [] as $material)
                                <option value="{{ $material->id }}" @selected(old('material_combination_id', $input['material_combination_id'] ?? '') == $material->id)>{{ $material->fabric->name }}{{ $material->lining ? ' + '.$material->lining->name : '' }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="flex flex-col gap-2 text-sm font-medium" for="pleat_option_id">
                        Franzimento
                        <select id="pleat_option_id" name="pleat_option_id" required class="rounded-lg border border-zinc-300 bg-white px-3 py-3 text-base">
                            <option value="">Selecione</option>
                            @foreach ($product->curtainPricingProfile?->pleatOptions ?? [] as $pleat)
                                <option value="{{ $pleat->id }}" @selected(old('pleat_option_id', $input['pleat_option_id'] ?? '') == $pleat->id)>{{ $pleat->name }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="flex flex-col gap-2 text-sm font-medium" for="rod_option_id">
                        Varão
                        <select id="rod_option_id" name="rod_option_id" required class="rounded-lg border border-zinc-300 bg-white px-3 py-3 text-base">
                            <option value="">Selecione</option>
                            @foreach ($product->curtainPricingProfile?->rodOptions ?? [] as $rod)
                                <option value="{{ $rod->id }}" @selected(old('rod_option_id', $input['rod_option_id'] ?? '') == $rod->id)>{{ $rod->name }}</option>
                            @endforeach
                        </select>
                    </label>

                    <div class="grid grid-cols-2 gap-4">
                        <label class="flex flex-col gap-2 text-sm font-medium" for="width_cm">
                            Largura (cm)
                            <input id="width_cm" name="width_cm" type="number" inputmode="numeric" min="1" max="10000" required value="{{ old('width_cm', $input['width_cm'] ?? 200) }}" class="w-full rounded-lg border border-zinc-300 px-3 py-3 text-base">
                        </label>
                        <label class="flex flex-col gap-2 text-sm font-medium" for="height_cm">
                            Altura (cm)
                            <input id="height_cm" name="height_cm" type="number" inputmode="numeric" min="1" max="10000" required value="{{ old('height_cm', $input['height_cm'] ?? 260) }}" class="w-full rounded-lg border border-zinc-300 px-3 py-3 text-base">
                        </label>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="flex flex-col gap-2 text-sm font-medium" for="parts_override">
                            Partes do tecido (ajustável)
                            <input id="parts_override" name="parts_override" type="number" inputmode="numeric" min="1" max="20" value="{{ old('parts_override', $input['parts_override'] ?? '') }}" class="w-full rounded-lg border border-zinc-300 px-3 py-3 text-base">
                        </label>
                        <label class="flex flex-col gap-2 text-sm font-medium" for="installation_price">
                            Instalação em R$ (opcional)
                            <input id="installation_price" name="installation_price" type="text" inputmode="decimal" placeholder="Ex.: 200,00" value="{{ old('installation_price', $input['installation_price'] ?? '') }}" class="w-full rounded-lg border border-zinc-300 px-3 py-3 text-base">
                        </label>
                    </div>
                    <p class="text-xs leading-5 text-zinc-500">O sistema sugere as partes nas larguras documentadas e a instalação entre dois preços da mesma largura. Confira e ajuste os valores se necessário.</p>
                    @if ($quote && ($quote['parts_suggested'] ?? false))
                        <p class="text-xs font-medium text-amber-800">A quantidade de partes acima é uma sugestão para esta prévia e pode ser alterada.</p>
                    @endif
                    @if ($quote && ($quote['installation_suggested'] ?? false))
                        <p class="text-xs font-medium text-amber-800">O valor de instalação preenchido acima é uma sugestão para esta medida, não um preço confirmado da tabela.</p>
                    @endif
                    <p class="text-xs leading-5 text-zinc-500">Medidas sem uma regra de preço completa ficam para confirmação da loja.</p>
                    <button type="submit" class="rounded-lg bg-brand px-5 py-3 text-sm font-semibold text-white hover:bg-red-900">Calcular orçamento</button>
                </form>

                <section class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="result-title">
                    <h2 id="result-title" class="text-xl font-semibold">Resultado</h2>
                    @if ($quote === null)
                        <p class="mt-3 text-sm text-zinc-600">Preencha as opções e clique em “Calcular orçamento”.</p>
                    @elseif ($quote['status'] !== 'ready')
                        <div role="status" class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                            <p class="font-semibold">Não foi possível fechar este orçamento ainda.</p>
                            <p class="mt-2">É preciso resolver estes pontos:</p>
                            <ul class="mt-2 list-inside list-disc space-y-1">
                                @foreach ($reviewReasons as $reason)
                                    <li>{{ $reason }}</li>
                                @endforeach
                            </ul>
                            <p class="mt-3">Depois de conferir e ajustar esses dados, calcule novamente. Por enquanto, não há total para passar ao cliente.</p>
                        </div>
                    @else
                        @if ($quote['uses_adjustment'] ?? false)
                            <p class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900">Prévia com valor sugerido ou informado pela loja. Confira as partes e as condições da instalação antes de apresentar ao cliente.</p>
                        @endif
                        <div data-internal-details class="mt-4 rounded-xl bg-zinc-50 p-4 text-sm text-zinc-700">
                            <p class="font-semibold">Detalhes internos</p>
                            <p class="mt-2">Tecido consumido: {{ number_format($quote['consumption_cm'] / 100, 2, ',', '.') }} m</p>
                            @if ($quote['parts'] !== null)
                                <p>Partes: {{ $quote['parts'] }}</p>
                            @endif
                            <p>Varão: {{ $quote['rod_segments'] }} × {{ number_format($quote['rod_length_cm'] / 100, 2, ',', '.') }} m</p>
                            <dl class="mt-3 flex flex-col gap-2 border-t border-zinc-200 pt-3">
                                <div class="flex justify-between gap-3"><dt>Cortina</dt><dd>R$ {{ number_format($quote['curtain_cents'] / 100, 2, ',', '.') }}</dd></div>
                                <div class="flex justify-between gap-3"><dt>Varão</dt><dd>R$ {{ number_format($quote['rod_cents'] / 100, 2, ',', '.') }}</dd></div>
                                <div class="flex justify-between gap-3"><dt>Instalação</dt><dd>R$ {{ number_format($quote['installation_cents'] / 100, 2, ',', '.') }}</dd></div>
                            </dl>
                        </div>
                        <div data-client-summary class="mt-5 rounded-xl border border-brand/20 bg-red-50 p-4">
                            <h3 class="font-semibold text-brand">Resumo para o cliente</h3>
                            <p class="mt-2 text-sm">{{ $product->name }}</p>
                            <p class="text-sm">{{ $quote['fabric_name'] }}{{ $quote['lining_name'] ? ' + '.$quote['lining_name'] : '' }}</p>
                            <p class="text-sm">Varão incluso · Instalação inclusa</p>
                            <p class="mt-3 text-xl font-bold">Total estimado: R$ {{ number_format($quote['total_cents'] / 100, 2, ',', '.') }}</p>
                        </div>
                        <p class="mt-3 text-xs leading-5 text-zinc-500">Prévia sujeita à confirmação das medidas e condições pela loja.</p>
                    @endif
                </section>
            </div>
        @endif
    @endif
@endsection
