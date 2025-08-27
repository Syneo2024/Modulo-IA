<?php

namespace Aip\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyCollaboratorScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'collaborator_id',
        'date',
        'module_id',
        'final_score',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function collaborator()
    {
        return $this->belongsTo(Collaborator::class);
    }

    public function module()
    {
        return $this->belongsTo(Module::class);
    }
}
