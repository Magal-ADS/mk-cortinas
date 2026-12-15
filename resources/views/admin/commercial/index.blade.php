@extends('admin.layout')
@section('title', $definition['title'])
@section('content')
    <div class="flex flex-col gap-2">
        <p class="text-xs font-semibold uppercase tracking-widest text-brand">Orçamentos sob medida</p>
        <h1 class="text-3xl font-semibold">Configurações comerciais</h1>
        <p class="text-sm text-zinc-600">Cadastre somente valores e faixas confirmados pela loja. Uma medida sem configuração válida pede confirmação manual no orçamento público.</p>
    </div>

    <nav aria-label="Tabelas comerciais" class="flex flex-wrap gap-2">
        @foreach ($sections as $key => $item)
            <a href="{{ route('admin.commercial.index', $key) }}" @if ($key === $section) aria-current="page" @endif class="rounded-lg border px-3 py-2 text-sm font-medium {{ $key === $section ? 'border-brand bg-red-50 text-brand' : 'border-zinc-200 bg-white text-zinc-700 hover:border-brand' }}">{{ $item['title'] }}</a>
        @endforeach
    </nav>

    <section class="flex flex-col gap-5" aria-labelledby="section-title">
        <div>
            <h2 id="section-title" class="text-2xl font-semibold">{{ $definition['title'] }}</h2>
            @if ($section === 'installations')
                <p class="mt-1 text-sm text-zinc-600">A tabela recebida da Tati ainda não define todas as medidas intermediárias. Cadastre apenas faixas explicitamente confirmadas; limites inclusivos e sobreposições são verificados ao salvar.</p>
            @elseif ($section === 'parts')
                <p class="mt-1 text-sm text-zinc-600">As faixas pertencem a uma opção de franzimento. Cadastre apenas medidas e quantidades confirmadas.</p>
            @elseif ($section === 'profiles')
                <p class="mt-1 text-sm text-zinc-600">Um perfil por produto sob medida. Ative apenas quando seus parâmetros comerciais estiverem conferidos.</p>
            @elseif ($section === 'pleats')
                <p class="mt-1 text-sm text-zinc-600">Os nomes comerciais das opções ainda serão confirmados com a Tati.</p>
            @endif
        </div>

        <div class="rounded-2xl border border-zinc-200 bg-white p-5 sm:p-6">
            <h3 class="mb-4 text-lg font-semibold">Adicionar configuração</h3>
            <form method="POST" action="{{ route('admin.commercial.store', $section) }}" class="flex flex-col gap-5">
                @csrf
                <input type="hidden" name="form_record" value="new">
                @include('admin.commercial.fields', ['record' => null, 'formKey' => 'new'])
                <button type="submit" class="w-fit rounded-lg bg-brand px-5 py-3 text-sm font-semibold text-white hover:bg-red-900">Adicionar</button>
            </form>
        </div>

        <div class="flex flex-col gap-4">
            <h3 class="text-lg font-semibold">Configurações cadastradas</h3>
            @forelse ($records as $record)
                <form method="POST" action="{{ route('admin.commercial.update', [$section, $record->id]) }}" class="flex flex-col gap-5 rounded-2xl border border-zinc-200 bg-white p-5 sm:p-6">
                    @csrf @method('PUT')
                    <input type="hidden" name="form_record" value="{{ $record->id }}">
                    <p class="text-sm font-semibold text-zinc-700">Registro #{{ $record->id }}</p>
                    @include('admin.commercial.fields', ['formKey' => (string) $record->id])
                    <button type="submit" class="w-fit rounded-lg border border-zinc-300 px-5 py-3 text-sm font-semibold hover:border-brand hover:text-brand">Salvar alterações</button>
                </form>
            @empty
                <p class="rounded-2xl border border-zinc-200 bg-white p-6 text-sm text-zinc-600">Nenhuma configuração cadastrada nesta tabela.</p>
            @endforelse
        </div>
        {{ $records->links() }}
    </section>
@endsection
