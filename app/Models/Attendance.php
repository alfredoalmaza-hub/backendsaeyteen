<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'aspirant_id',
        'phase_id',
        'status',
        'marked_by',
        'marked_at',
    ];

    protected $casts = [
        'marked_at' => 'datetime',
    ];

    /**
     * Aspirant for this attendance
     */
    public function aspirant()
    {
        return $this->belongsTo(Aspirant::class);
    }

    /**
     * Phase for this attendance
     */
    public function phase()
    {
        return $this->belongsTo(Phase::class);
    }

    /**
     * User who marked this attendance
     */
    public function markedBy()
    {
        return $this->belongsTo(User::class, 'marked_by');
    }
}
