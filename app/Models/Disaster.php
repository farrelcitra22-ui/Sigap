<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Disaster extends Model
{
    protected $fillable = ['name', 'type', 'location', 'event_date', 'victim_count',
        'description', 'photo', 'damage_level', 'reporter_name', 'reporter_phone', 'status', 'is_verified'];

    protected function casts(): array
    {
        return ['event_date' => 'date', 'is_verified' => 'boolean'];
    }
}
