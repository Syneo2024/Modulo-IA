<?php

namespace Aip\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MeasurementRange extends Model
{
    use HasFactory;

    protected $fillable = [
        'indicator_setting_id',
        'threshold_value',
        'penalty_percentage',
    ];

    public function indicatorSetting()
    {
        return $this->belongsTo(IndicatorSetting::class);
    }
}
