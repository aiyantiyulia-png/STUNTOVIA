<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Child extends Model
{
    protected $fillable = [
    'user_id',
    'name',
    'birth_date',
    'gender',
    'parent_name',
    'address',
    'father_height',
    'mother_height',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function growthMonitorings(): HasMany
    {
    return $this->hasMany(GrowthMonitoring::class);
    }
}
