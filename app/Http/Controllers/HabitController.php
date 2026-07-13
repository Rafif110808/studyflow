<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use Illuminate\Http\Request;

class HabitController extends Controller
{
    public function index()
    {
        $habits = Habit::where('user_id', auth()->id())
            ->latest()
            ->get();

        $completedToday = $habits->filter->is_completed_today->count();
        $totalActive = $habits->where('is_active', true)->count();
        $longestStreak = $habits->max('streak') ?? 0;

        return view('habits.index', compact(
            'habits', 'completedToday', 'totalActive', 'longestStreak'
        ));
    }

    public function create()
    {
        return view('habits.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',
            'is_active' => 'boolean',
        ]);

        Habit::create([
            'user_id' => auth()->id(),
            'name' => $validated['name'],
            'icon' => $validated['icon'] ?? null,
            'color' => $validated['color'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('habits.index');
    }

    public function edit(Habit $habit)
    {
        return view('habits.edit', compact('habit'));
    }

    public function update(Request $request, Habit $habit)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',
            'is_active' => 'boolean',
        ]);

        $habit->update([
            'name' => $validated['name'],
            'icon' => $validated['icon'] ?? null,
            'color' => $validated['color'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('habits.index');
    }

    public function destroy(Habit $habit)
    {
        $habit->delete();
        return redirect()->route('habits.index');
    }

    public function toggleCheck(Habit $habit)
    {
        $today = now()->toDateString();

        $log = $habit->logs()->where('check_date', $today)->first();

        if ($log) {
            $log->delete();
        } else {
            $habit->logs()->create(['check_date' => $today]);
        }

        return redirect()->route('habits.index');
    }

    public function toggleActive(Habit $habit)
    {
        $habit->update(['is_active' => !$habit->is_active]);
        return redirect()->route('habits.index');
    }
}
