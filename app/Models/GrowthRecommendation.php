<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GrowthRecommendation extends Model
{
    protected $table = 'growth_recommendations';

    protected $fillable = [
        'category_key',
        'title',
        'description',
        'action',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
