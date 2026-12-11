<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $products = Product::query()
            ->where('is_active', true)
            ->whereHas('curtainModel', fn (Builder $query): Builder => $query->where('is_active', true))
            ->whereHas('colors', fn (Builder $query): Builder => $query->where('is_active', true))
            ->with(['curtainModel', 'images'])
            ->orderBy('name')
            ->get();

        return view('home', ['products' => $products]);
    }
}
