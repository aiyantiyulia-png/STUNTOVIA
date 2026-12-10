<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GrowthStandard extends Model
{
    protected $table = 'growth_standards';

    protected $fillable = [
        'indicator',
        'gender',
        'measurement',
        'l_value',
        'm_value',
        's_value',
    ];

    protected $casts = [
        'measurement' => 'float',
        'l_value' => 'float',
        'm_value' => 'float',
        's_value' => 'float',
    ];
}
