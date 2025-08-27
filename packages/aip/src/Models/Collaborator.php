<?php

namespace Aip\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Collaborator extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'full_name',
        'cuil',
        'status',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function incidents()
    {
        return $this->hasMany(Incident::class);
    }

    public function achievements()
    {
        return $this->belongsToMany(Achievement::class, 'collaborator_achievements')->withTimestamps();
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
