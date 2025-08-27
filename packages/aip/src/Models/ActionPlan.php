<?php

namespace Aip\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActionPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'incident_id',
        'assigned_to_collaborator_id',
        'status',
        'due_date',
        'resolution_media_url',
    ];

    public function incident()
    {
        return $this->belongsTo(Incident::class);
    }

    public function assignedCollaborator()
    {
        return $this->belongsTo(Collaborator::class, 'assigned_to_collaborator_id');
    }
}
