<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['rod_option_id', 'length_cm', 'price_cents', 'is_selectable'])]
class RodPrice extends Model
{
    protected function casts(): array
    {
        return ['is_selectable' => 'boolean'];
    }
}
