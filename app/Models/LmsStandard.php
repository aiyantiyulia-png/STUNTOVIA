<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LmsStandard extends Model
{
    protected $table = 'lms_standards';

    protected $fillable = [
        'gender',
        'day',
        'l_value',
        'm_value',
        's_value',
    ];

    protected $casts = [
        'day' => 'integer',
        'l_value' => 'float',
        'm_value' => 'float',
        's_value' => 'float',
    ];
}
