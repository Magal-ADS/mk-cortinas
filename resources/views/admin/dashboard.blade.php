@extends('admin.layout')
@section('title', 'Painel')
@section('content')
    <div class="flex flex-col gap-2">
        <p class="text-sm font-semibold uppercase tracking-widest text-brand">Área administrativa</p>
        <h1 class="text-3xl font-semibold tracking-tight">Olá, {{ auth()->user()->name }}</h1>
        <p class="text-zinc-600">Monte orçamentos e gerencie o catálogo e os preços da loja.</p>
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <a href="{{ route('admin.quotes.index') }}" class="rounded-2xl border border-brand bg-red-50 p-6 shadow-sm hover:bg-red-100">
            <p class="text-xl font-semibold text-brand">Montar orçamento</p>
            <p class="mt-2 text-sm text-zinc-700">Escolha a cortina, informe as medidas e veja o cálculo para o cliente.</p>
        </a>
        <a href="{{ route('admin.models.index') }}" class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm hover:border-brand">
            <p class="text-xl font-semibold">Modelos de cortina</p>
            <p class="mt-2 text-sm text-zinc-600">Cadastrar e editar modelos</p>
        </a>
        <a href="{{ route('admin.products.index') }}" class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm hover:border-brand">
            <p class="text-xl font-semibold">Produtos cadastrados: {{ $productCount }}</p>
            <p class="mt-2 text-sm text-zinc-600">{{ $activeProductCount }} marcado(s) como ativo(s). Gerencie cores e fotos.</p>
        </a>
        <a href="{{ route('admin.commercial.index') }}" class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm hover:border-brand">
            <p class="text-xl font-semibold">Configurações comerciais</p>
            <p class="mt-2 text-sm text-zinc-600">Perfis, materiais, franzimento, varões e instalação.</p>
        </a>
    </div>
    <a href="{{ route('home') }}" class="w-fit text-sm font-semibold text-brand underline underline-offset-4">Ver vitrine pública</a>
@endsection
