<?php

namespace App\Enums;

enum PricingMethod: string
{
    case Fixed = 'fixed';
    case SquareMeter = 'square_meter';
    case LinearMeter = 'linear_meter';
    case CustomCurtain = 'custom_curtain';

    public function label(): string
    {
        return match ($this) {
            self::Fixed => 'Preço fixo',
            self::SquareMeter => 'Por metro quadrado',
            self::LinearMeter => 'Por metro linear de largura',
            self::CustomCurtain => 'Cortina sob medida',
        };
    }
}
