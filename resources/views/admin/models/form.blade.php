@extends('admin.layout')
@section('title', $model->exists ? 'Editar modelo' : 'Novo modelo')
@section('content')
    <a href="{{ route('admin.models.index') }}" class="w-fit text-sm text-brand underline underline-offset-4">← Voltar aos modelos</a>
    <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-brand">Catálogo</p>
        <h1 class="mt-2 text-3xl font-semibold">{{ $model->exists ? 'Editar modelo' : 'Novo modelo' }}</h1>
    </div>
    <form method="POST" action="{{ $model->exists ? route('admin.models.update', $model) : route('admin.models.store') }}" class="flex max-w-2xl flex-col gap-5 rounded-2xl border border-zinc-200 bg-white p-5 sm:p-7">
        @csrf
        @if ($model->exists) @method('PUT') @endif
        <label class="flex flex-col gap-2 text-sm font-medium">Nome
            <input name="name" required maxlength="255" value="{{ old('name', $model->name) }}" class="rounded-lg border border-zinc-300 px-3 py-3 text-base">
        </label>
        <label class="flex flex-col gap-2 text-sm font-medium">Identificador da URL
            <input name="slug" maxlength="255" value="{{ old('slug', $model->slug) }}" placeholder="Gerado a partir do nome se vazio" class="rounded-lg border border-zinc-300 px-3 py-3 text-base">
        </label>
        <label class="flex flex-col gap-2 text-sm font-medium">Descrição
            <textarea name="description" rows="4" maxlength="5000" class="rounded-lg border border-zinc-300 px-3 py-3 text-base">{{ old('description', $model->description) }}</textarea>
        </label>
        <label class="flex items-center gap-3 text-sm font-medium">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $model->exists ? $model->is_active : true)) class="h-5 w-5 accent-brand"> Modelo ativo
        </label>
        <button type="submit" class="w-fit rounded-lg bg-brand px-5 py-3 font-semibold text-white hover:bg-red-900">Salvar modelo</button>
    </form>
@endsection
