<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Phase extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'phase_number',
        'name',
        'status',
        'activated_by',
        'activated_at',
        'completed_at',
    ];

    protected $casts = [
        'activated_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * Batch this phase belongs to
     */
    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    /**
     * User who activated this phase
     */
    public function activatedBy()
    {
        return $this->belongsTo(User::class, 'activated_by');
    }

    /**
     * Attendance records for this phase
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Check if phase is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if all aspirants are marked
     */
    public function allAspirantsMarked(): bool
    {
        $totalAspirants = $this->batch->aspirants()->count();
        $markedAspirants = $this->attendances()->whereNotNull('status')->count();

        return $totalAspirants === $markedAspirants;
    }
}
