@extends('admin.layout')
@section('title', 'Produtos')
@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-brand">Catálogo</p>
            <h1 class="mt-2 text-3xl font-semibold">Produtos</h1>
            <p class="mt-2 text-sm text-zinc-600">Mantenha os produtos e opções exibidos na vitrine.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="rounded-lg bg-brand px-4 py-3 text-sm font-semibold text-white hover:bg-red-900">Novo produto</a>
    </div>
    <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white">
        @forelse ($products as $product)
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-zinc-100 p-5 last:border-b-0">
                <div>
                    <h2 class="font-semibold">{{ $product->name }}</h2>
                    <p class="text-sm text-zinc-600">{{ $product->curtainModel->name }} · {{ $product->colors_count }} cor(es) · {{ $product->images_count }} foto(s) · {{ $product->is_active ? 'Ativo' : 'Desativado' }}</p>
                </div>
                <div class="flex items-center gap-4">
                    @if ($product->pricing_method === \App\Enums\PricingMethod::CustomCurtain)
                        <a href="{{ route('admin.quotes.index', ['product' => $product->slug]) }}" class="text-sm font-semibold text-brand underline underline-offset-4">Montar orçamento</a>
                    @endif
                    <a href="{{ route('admin.products.edit', $product) }}" class="text-sm font-semibold text-brand underline underline-offset-4">Editar</a>
                </div>
            </div>
        @empty
            <p class="p-6 text-sm text-zinc-600">Nenhum produto cadastrado.</p>
        @endforelse
    </div>
    {{ $products->links() }}
@endsection
