<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyReminder extends Model
{
    protected $fillable = [
        'user_id',
        'time',
        'days',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'days' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function user ()
    {
        return $this->belongsTo(User::class);
    }
}
