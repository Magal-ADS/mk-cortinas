<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveCommercialSettingRequest;
use App\Models\CurtainPricingProfile;
use App\Models\Fabric;
use App\Models\Lining;
use App\Models\PleatOption;
use App\Models\Product;
use App\Models\RodOption;
use App\Support\CommercialSettings;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CommercialSettingController extends Controller
{
    public function index(string $section = 'profiles'): View
    {
        $definition = CommercialSettings::sections()[$section] ?? abort(404);
        $model = $definition['model'];

        return view('admin.commercial.index', [
            'section' => $section,
            'definition' => $definition,
            'sections' => CommercialSettings::sections(),
            'records' => $model::query()->orderBy('id')->paginate(20),
            'options' => $this->options(),
        ]);
    }

    public function store(SaveCommercialSettingRequest $request, string $section): RedirectResponse
    {
        $model = CommercialSettings::sections()[$section]['model'];
        $model::query()->create($request->attributesForStorage());

        return redirect()->route('admin.commercial.index', $section)->with('status', 'Configuração cadastrada.');
    }

    public function update(SaveCommercialSettingRequest $request, string $section, int $record): RedirectResponse
    {
        $model = CommercialSettings::sections()[$section]['model'];
        $model::query()->findOrFail($record)->update($request->attributesForStorage());

        return redirect()->route('admin.commercial.index', $section)->with('status', 'Configuração atualizada.');
    }

    /** @return array<string, array<int, string>> */
    private function options(): array
    {
        return [
            'products' => Product::query()->where('pricing_method', 'custom_curtain')->orderBy('name')->pluck('name', 'id')->all(),
            'profiles' => CurtainPricingProfile::query()->with('product')->orderBy('id')->get()
                ->mapWithKeys(fn (CurtainPricingProfile $profile): array => [$profile->id => $profile->product->name.' (#'.$profile->id.')'])->all(),
            'fabrics' => Fabric::query()->orderBy('name')->pluck('name', 'id')->all(),
            'linings' => Lining::query()->orderBy('name')->pluck('name', 'id')->all(),
            'pleats' => PleatOption::query()->orderBy('name')->get()
                ->mapWithKeys(fn (PleatOption $pleat): array => [$pleat->id => $pleat->name.' · perfil #'.$pleat->curtain_pricing_profile_id])->all(),
            'rods' => RodOption::query()->orderBy('name')->get()
                ->mapWithKeys(fn (RodOption $rod): array => [$rod->id => $rod->name.' · perfil #'.$rod->curtain_pricing_profile_id])->all(),
        ];
    }
}
