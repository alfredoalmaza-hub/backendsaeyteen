<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Zone extends Model
{
    use HasFactory;

    protected $fillable = [
        'zone_number',
        'name',
    ];

    /**
     * Chapels in this zone
     */
    public function chapels()
    {
        return $this->hasMany(Chapel::class);
    }

    /**
     * Aspirants in this zone
     */
    public function aspirants()
    {
        return $this->hasMany(Aspirant::class);
    }
}
