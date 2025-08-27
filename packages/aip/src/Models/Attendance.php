<?php

namespace Aip\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'collaborator_id',
        'shift_id',
        'clock_in',
        'clock_out',
    ];

    public function collaborator()
    {
        return $this->belongsTo(Collaborator::class);
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }
}
