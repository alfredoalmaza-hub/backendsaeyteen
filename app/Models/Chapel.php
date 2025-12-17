<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Chapel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'zone_id',
    ];

    /**
     * Zone this chapel belongs to
     */
    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }

    /**
     * Aspirants from this chapel
     */
    public function aspirants()
    {
        return $this->hasMany(Aspirant::class);
    }
}
