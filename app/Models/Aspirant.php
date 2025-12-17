<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Aspirant extends Model
{
    use HasFactory;

    protected $fillable = [
        'aspirant_id',
        'first_name',
        'last_name',
        'contact_number',
        'birthdate',
        'zone_id',
        'chapel_id',
        'batch_id',
        'added_by',
        'is_installed',
    ];

    protected $casts = [
        'birthdate' => 'date:Y-m-d',
        'is_installed' => 'boolean',
    ];

    /**
     * Attributes to always append to model
     */
    protected $appends = ['full_name'];

    /**
     * Get full name
     */
    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    /**
     * Zone of this aspirant
     */
    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }

    /**
     * Chapel of this aspirant
     */
    public function chapel()
    {
        return $this->belongsTo(Chapel::class);
    }

    /**
     * Batch this aspirant belongs to
     */
    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    /**
     * User who added this aspirant
     */
    public function addedBy()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    /**
     * Attendance records for this aspirant
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
