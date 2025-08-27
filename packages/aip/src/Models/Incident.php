<?php

namespace Aip\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'indicator_code',
        'collaborator_id',
        'event_timestamp',
        'media_url',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'event_timestamp' => 'datetime',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function collaborator()
    {
        return $this->belongsTo(Collaborator::class);
    }

    public function indicator()
    {
        return $this->belongsTo(Indicator::class, 'indicator_code', 'indicator_code');
    }

    public function actionPlan()
    {
        return $this->hasOne(ActionPlan::class);
    }
}
