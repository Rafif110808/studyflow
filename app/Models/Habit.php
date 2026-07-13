<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Habit extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'icon',
        'color',
        'is_active',
    ];

    protected $appends = ['streak', 'is_completed_today'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function logs()
    {
        return $this->hasMany(HabitLog::class);
    }

    public function getIsCompletedTodayAttribute()
    {
        return $this->logs()
            ->where('check_date', now()->toDateString())
            ->exists();
    }

    public function getStreakAttribute()
    {
        $dates = $this->logs()
            ->orderBy('check_date', 'desc')
            ->pluck('check_date')
            ->map(fn($d) => Carbon::parse($d)->format('Y-m-d'));

        if ($dates->isEmpty()) return 0;

        $today = now()->format('Y-m-d');
        $yesterday = now()->subDay()->format('Y-m-d');

        $startDate = $dates->first() === $today
            ? Carbon::parse($today)
            : Carbon::parse($yesterday);

        if ($dates->first() !== $startDate->format('Y-m-d')) {
            return 0;
        }

        $streak = 0;
        foreach ($dates as $dateStr) {
            if ($dateStr === $startDate->format('Y-m-d')) {
                $streak++;
                $startDate->subDay();
            } elseif ($dateStr < $startDate->format('Y-m-d')) {
                break;
            }
        }

        return $streak;
    }
}
