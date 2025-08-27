<?php

namespace Aip\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IndicatorSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'indicator_id',
        'is_active',
        'score_points',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function indicator()
    {
        return $this->belongsTo(Indicator::class);
    }

    public function measurementRanges()
    {
        return $this->hasMany(MeasurementRange::class);
    }
}
