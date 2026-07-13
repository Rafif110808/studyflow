<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HabitLog extends Model
{
    protected $fillable = [
        'habit_id',
        'check_date',
    ];

    protected function casts(): array
    {
        return [
            'check_date' => 'date',
        ];
    }

    public function habit()
    {
        return $this->belongsTo(Habit::class);
    }
}
