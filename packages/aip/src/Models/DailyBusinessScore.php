<?php

namespace Aip\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyBusinessScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'date',
        'overall_score',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
