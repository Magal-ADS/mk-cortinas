@extends('admin.layout')
@section('title', 'Modelos de cortina')
@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-brand">Catálogo</p>
            <h1 class="mt-2 text-3xl font-semibold">Modelos de cortina</h1>
            <p class="mt-2 text-sm text-zinc-600">Organize os tipos de cortina oferecidos pela loja.</p>
        </div>
        <a href="{{ route('admin.models.create') }}" class="rounded-lg bg-brand px-4 py-3 text-sm font-semibold text-white hover:bg-red-900">Novo modelo</a>
    </div>
    <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white">
        @forelse ($models as $model)
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-zinc-100 p-5 last:border-b-0">
                <div>
                    <h2 class="font-semibold">{{ $model->name }}</h2>
                    <p class="text-sm text-zinc-600">{{ $model->products_count }} produto(s) · {{ $model->is_active ? 'Ativo' : 'Desativado' }}</p>
                </div>
                <a href="{{ route('admin.models.edit', $model) }}" class="text-sm font-semibold text-brand underline underline-offset-4">Editar</a>
            </div>
        @empty
            <p class="p-6 text-sm text-zinc-600">Nenhum modelo cadastrado.</p>
        @endforelse
    </div>
    {{ $models->links() }}
@endsection
