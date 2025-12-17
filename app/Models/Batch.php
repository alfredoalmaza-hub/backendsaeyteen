<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Batch extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'status',
        'created_by',
        'activated_at',
        'completed_at',
    ];

    protected $casts = [
        'activated_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * User who created this batch
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Aspirants in this batch
     */
    public function aspirants()
    {
        return $this->hasMany(Aspirant::class);
    }

    /**
     * Phases in this batch
     */
    public function phases()
    {
        return $this->hasMany(Phase::class)->orderBy('phase_number');
    }

    /**
     * Check if batch is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Get active phase
     */
    public function activePhase()
    {
        return $this->phases()->where('status', 'active')->first();
    }
}
