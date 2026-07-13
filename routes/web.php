<?php

use App\Models\Task;
use App\Models\StudyReminder;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HabitController;
use App\Http\Controllers\StudyReminderController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Carbon\Carbon;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/timer', function () {
        return view('timer.index');
    })->name('timer.index');

    Route::get('/calendar', function (Request $request) {
        $month = (int)($request->month ?? now()->month);
        $year = (int)($request->year ?? now()->year);

        $tasks = Task::where('user_id', auth()->id())
            ->whereNotNull('deadline')
            ->whereYear('deadline', $year)
            ->whereMonth('deadline', $month)
            ->orderBy('deadline')
            ->get()
            ->groupBy(function ($task) {
                return Carbon::parse($task->deadline)->format('Y-m-d');
            });

        $firstDay = Carbon::create($year, $month, 1);
        $lastDay = $firstDay->copy()->endOfMonth();
        $startOfWeek = $firstDay->copy()->startOfWeek(Carbon::MONDAY);
        $endOfWeek = $lastDay->copy()->endOfWeek(Carbon::SUNDAY);

        $calendarDays = [];
        $current = $startOfWeek->copy();
        while ($current <= $endOfWeek) {
            $dateKey = $current->format('Y-m-d');
            $calendarDays[] = (object)[
                'date' => $current->copy(),
                'isCurrentMonth' => $current->month === $month,
                'isToday' => $current->isToday(),
                'tasks' => $tasks->get($dateKey, collect()),
            ];
            $current->addDay();
        }

        $tasksJson = $tasks->map(function ($taskCollection) {
            return $taskCollection->map(function ($task) {
                return [
                    'id' => $task->id,
                    'title' => $task->title,
                    'description' => $task->description ?? '',
                    'priority' => $task->priority,
                    'status' => $task->status,
                    'deadline' => $task->deadline,
                ];
            });
        });

        $prevMonth = $firstDay->copy()->subMonth();
        $nextMonth = $firstDay->copy()->addMonth();
        $monthName = $firstDay->translatedFormat('F Y');

        return view('calendar.index', compact(
            'calendarDays', 'month', 'year', 'monthName', 'prevMonth', 'nextMonth', 'tasksJson'
        ));
    })->name('calendar.index');

    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');

    Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');

    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');

    Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');

    Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    
    Route::patch('/tasks/{task}/toggle-status', [TaskController::class, 'toggleStatus'])->name('tasks.toggle-status');

    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');  

    Route::get('/habits', [HabitController::class, 'index'])->name('habits.index');
    Route::get('/habits/create', [HabitController::class, 'create'])->name('habits.create');
    Route::post('/habits', [HabitController::class, 'store'])->name('habits.store');
    Route::get('/habits/{habit}/edit', [HabitController::class, 'edit'])->name('habits.edit');
    Route::put('/habits/{habit}', [HabitController::class, 'update'])->name('habits.update');
    Route::delete('/habits/{habit}', [HabitController::class, 'destroy'])->name('habits.destroy');
    Route::post('/habits/{habit}/toggle-check', [HabitController::class, 'toggleCheck'])->name('habits.toggle-check');
    Route::post('/habits/{habit}/toggle-active', [HabitController::class, 'toggleActive'])->name('habits.toggle-active');

    Route::get('/reminders', [StudyReminderController::class, 'index'])->name('reminders.index');
    Route::post('/reminders', [StudyReminderController::class, 'store'])->name('reminders.store');
    Route::put('/reminders/{reminder}', [StudyReminderController::class, 'update'])->name('reminders.update');
    Route::delete('/reminders/{reminder}', [StudyReminderController::class, 'destroy'])->name('reminders.destroy');
    Route::post('/reminders/{reminder}/toggle-active', [StudyReminderController::class, 'toggleActive'])->name('reminders.toggle-active');
});

Route::get('/dashboard', function () {
    $totalTasks = Task::where('user_id', auth()->id())->count();
    $completedTasks = Task::where('user_id', auth()->id())->where('status', 'selesai')->count();
    $pendingTasks = Task::where('user_id', auth()->id())->where('status', 'belum')->count();
    $highestPriority = Task::where('user_id', auth()->id())->where('priority', 'tinggi')->where('status', 'belum')->count();

    $urgentDeadlines = Task::where('user_id', auth()->id())
        ->where('status', 'belum')
        ->whereNotNull('deadline')
        ->orderBy('deadline', 'asc')
        ->limit(5)
        ->get();

    $todayDeadlineTasks = Task::where('user_id', auth()->id())
        ->where('status', 'belum')
        ->whereDate('deadline', now()->toDateString())
        ->get();

    $overdueTasks = Task::where('user_id', auth()->id())
        ->where('status', 'belum')
        ->where('deadline', '<', now()->toDateString())
        ->get();

    $studyReminders = StudyReminder::where('user_id', auth()->id())
        ->orderBy('time')
        ->get();

    return view('dashboard', compact(
        'totalTasks',
        'completedTasks',
        'pendingTasks',
        'highestPriority',
        'urgentDeadlines',
        'todayDeadlineTasks',
        'overdueTasks',
        'studyReminders'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
