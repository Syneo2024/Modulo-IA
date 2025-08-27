<?php

namespace Aip\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'name',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function collaborators()
    {
        return $this->hasMany(Collaborator::class);
    }

    public function incidents()
    {
        return $this->hasMany(Incident::class);
    }

    public function indicatorSettings()
    {
        return $this->hasMany(IndicatorSetting::class);
    }
}
