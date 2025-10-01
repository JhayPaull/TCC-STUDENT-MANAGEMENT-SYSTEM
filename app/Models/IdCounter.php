<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IdCounter extends Model
{
    protected $fillable = [
        'year',
        'type',
        'counter',
    ];

    /**
     * Get the next counter for a given year and type
     */
    public static function getNextCounter($year, $type)
    {
        $counter = self::firstOrCreate(
            ['year' => $year, 'type' => $type],
            ['counter' => 0]
        );
        
        $counter->increment('counter');
        
        return $counter->counter;
    }
}
