<?php

namespace App\Support;

use App\Models\CurtainPricingProfile;
use App\Models\Fabric;
use App\Models\InstallationRule;
use App\Models\Lining;
use App\Models\MaterialCombination;
use App\Models\PartRule;
use App\Models\PleatOption;
use App\Models\RodOption;
use App\Models\RodPrice;
use Illuminate\Database\Eloquent\Model;

class CommercialSettings
{
    /** @return array<string, array{title: string, model: class-string<Model>, fields: array<string, array{label: string, type: string, source?: string}>}> */
    public static function sections(): array
    {
        return [
            'profiles' => ['title' => 'Perfis de cálculo', 'model' => CurtainPricingProfile::class, 'fields' => [
                'product_id' => ['label' => 'Produto sob medida', 'type' => 'select', 'source' => 'products'],
                'inversion_height_limit_cm' => ['label' => 'Altura limite para inversão (cm)', 'type' => 'number'],
                'inversion_margin_cm' => ['label' => 'Margem com inversão (cm)', 'type' => 'number'],
                'cut_margin_cm' => ['label' => 'Margem de corte por parte (cm)', 'type' => 'number'],
                'useful_part_width_cm' => ['label' => 'Largura útil por parte (cm)', 'type' => 'number'],
                'max_single_rod_cm' => ['label' => 'Limite de varão único (cm)', 'type' => 'number'],
                'long_rod_segments' => ['label' => 'Barras acima do limite', 'type' => 'number'],
                'is_active' => ['label' => 'Perfil ativo', 'type' => 'checkbox'],
            ]],
            'fabrics' => ['title' => 'Tecidos', 'model' => Fabric::class, 'fields' => [
                'name' => ['label' => 'Nome', 'type' => 'text'],
                'is_active' => ['label' => 'Ativo', 'type' => 'checkbox'],
            ]],
            'linings' => ['title' => 'Forros', 'model' => Lining::class, 'fields' => [
                'name' => ['label' => 'Nome', 'type' => 'text'],
                'is_active' => ['label' => 'Ativo', 'type' => 'checkbox'],
            ]],
            'materials' => ['title' => 'Preços de tecido e forro', 'model' => MaterialCombination::class, 'fields' => [
                'curtain_pricing_profile_id' => ['label' => 'Perfil', 'type' => 'select', 'source' => 'profiles'],
                'fabric_id' => ['label' => 'Tecido', 'type' => 'select', 'source' => 'fabrics'],
                'lining_id' => ['label' => 'Forro (opcional)', 'type' => 'select', 'source' => 'linings'],
                'price_per_meter' => ['label' => 'Preço combinado por metro (R$)', 'type' => 'money'],
                'is_active' => ['label' => 'Ativo', 'type' => 'checkbox'],
            ]],
            'pleats' => ['title' => 'Opções de franzimento', 'model' => PleatOption::class, 'fields' => [
                'curtain_pricing_profile_id' => ['label' => 'Perfil', 'type' => 'select', 'source' => 'profiles'],
                'name' => ['label' => 'Nome exibido ao cliente', 'type' => 'text'],
                'inversion_multiplier' => ['label' => 'Multiplicador com inversão', 'type' => 'number'],
                'is_default' => ['label' => 'Opção padrão', 'type' => 'checkbox'],
                'is_active' => ['label' => 'Ativa', 'type' => 'checkbox'],
            ]],
            'parts' => ['title' => 'Faixas de partes', 'model' => PartRule::class, 'fields' => [
                'pleat_option_id' => ['label' => 'Opção de franzimento', 'type' => 'select', 'source' => 'pleats'],
                'min_width_cm' => ['label' => 'Largura mínima (cm)', 'type' => 'number'],
                'max_width_cm' => ['label' => 'Largura máxima (cm)', 'type' => 'number'],
                'parts' => ['label' => 'Quantidade de partes', 'type' => 'number'],
                'is_active' => ['label' => 'Ativa', 'type' => 'checkbox'],
            ]],
            'rods' => ['title' => 'Modelos de varão', 'model' => RodOption::class, 'fields' => [
                'curtain_pricing_profile_id' => ['label' => 'Perfil', 'type' => 'select', 'source' => 'profiles'],
                'name' => ['label' => 'Modelo', 'type' => 'text'],
                'is_active' => ['label' => 'Ativo', 'type' => 'checkbox'],
            ]],
            'rod-prices' => ['title' => 'Preços de varão', 'model' => RodPrice::class, 'fields' => [
                'rod_option_id' => ['label' => 'Modelo de varão', 'type' => 'select', 'source' => 'rods'],
                'length_cm' => ['label' => 'Tamanho comercial (cm)', 'type' => 'number'],
                'price' => ['label' => 'Preço por barra (R$)', 'type' => 'money'],
                'is_selectable' => ['label' => 'Disponível', 'type' => 'checkbox'],
            ]],
            'installations' => ['title' => 'Faixas de instalação', 'model' => InstallationRule::class, 'fields' => [
                'curtain_pricing_profile_id' => ['label' => 'Perfil', 'type' => 'select', 'source' => 'profiles'],
                'min_width_cm' => ['label' => 'Largura mínima (cm)', 'type' => 'number'],
                'max_width_cm' => ['label' => 'Largura máxima (cm)', 'type' => 'number'],
                'min_height_cm' => ['label' => 'Altura mínima (cm)', 'type' => 'number'],
                'max_height_cm' => ['label' => 'Altura máxima (cm)', 'type' => 'number'],
                'price' => ['label' => 'Preço da instalação (R$)', 'type' => 'money'],
                'is_active' => ['label' => 'Ativa', 'type' => 'checkbox'],
            ]],
        ];
    }

    /** @return array<int, string> */
    public static function booleanFields(string $section): array
    {
        $definition = self::sections()[$section] ?? abort(404);

        return array_keys(array_filter($definition['fields'], fn (array $field): bool => $field['type'] === 'checkbox'));
    }
}
