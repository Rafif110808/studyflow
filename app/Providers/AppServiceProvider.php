<?php

namespace App\Providers;

use App\Models\Habit;
use App\Models\StudyReminder;
use App\Models\Task;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {
            if (auth()->check()) {
                $user = auth()->user();

                $studyReminders = StudyReminder::where('user_id', $user->id)
                    ->where('is_active', true)
                    ->get()
                    ->map(function ($r) {
                        return [
                            'id' => $r->id,
                            'time' => $r->time,
                            'days' => $r->days,
                        ];
                    });

                $activeHabits = Habit::where('user_id', $user->id)
                    ->where('is_active', true)
                    ->count();

                $incompleteHabits = Habit::where('user_id', $user->id)
                    ->where('is_active', true)
                    ->get()
                    ->filter(function ($h) {
                        return !$h->is_completed_today;
                    })
                    ->count();

                $upcomingTasks = Task::where('user_id', $user->id)
                    ->where('status', 'belum')
                    ->whereNotNull('deadline')
                    ->whereDate('deadline', '<=', now()->addDay()->toDateString())
                    ->count();

                $view->with(compact(
                    'studyReminders',
                    'activeHabits',
                    'incompleteHabits',
                    'upcomingTasks'
                ));
            }
        });
    }
}
