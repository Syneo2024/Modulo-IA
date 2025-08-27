<?php

namespace Aip\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'badge_image_url',
    ];

    public function collaborators()
    {
        return $this->belongsToMany(Collaborator::class, 'collaborator_achievements')->withTimestamps();
    }
}
