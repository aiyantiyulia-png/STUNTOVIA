<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GrowthMonitoring extends Model
{
    protected $fillable = [
        'child_id',
        'measurement_date',
        'weight_kg',
        'height_cm',
        'measurement_method',
        'notes',
    ];

    protected $casts = [
        'measurement_date' => 'date',
    ];

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }
}
