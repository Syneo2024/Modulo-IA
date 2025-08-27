<?php

namespace Aip\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CollaboratorAchievement extends Model
{
    use HasFactory;

    protected $table = 'collaborator_achievements';

    protected $fillable = [
        'collaborator_id',
        'achievement_id',
        'awarded_at',
    ];

    protected $casts = [
        'awarded_at' => 'datetime',
    ];

    public function collaborator()
    {
        return $this->belongsTo(Collaborator::class);
    }

    public function achievement()
    {
        return $this->belongsTo(Achievement::class);
    }
}
