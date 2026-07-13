<?php

namespace App\Http\Controllers;

use App\Models\StudyReminder;
use Illuminate\Http\Request;

class StudyReminderController extends Controller
{
    public function index()
    {
        $reminders = StudyReminder::where('user_id', auth()->id())
            ->orderBy('time')
            ->get();

        return view('reminders.index', compact('reminders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'time' => 'required|date_format:H:i',
            'days' => 'required|array|min:1',
            'days.*' => 'required|string|in:senin,selasa,rabu,kamis,jumat,sabtu,minggu',
            'is_active' => 'boolean',
        ]);

        StudyReminder::create([
            'user_id' => auth()->id(),
            'time' => $validated['time'],
            'days' => $validated['days'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('reminders.index');
    }

    public function update(Request $request, StudyReminder $reminder)
    {
        $validated = $request->validate([
            'time' => 'required|date_format:H:i',
            'days' => 'required|array|min:1',
            'days.*' => 'required|string|in:senin,selasa,rabu,kamis,jumat,sabtu,minggu',
            'is_active' => 'boolean',
        ]);

        $reminder->update([
            'time' => $validated['time'],
            'days' => $validated['days'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('reminders.index');
    }

    public function destroy(StudyReminder $reminder)
    {
        $reminder->delete();
        return redirect()->route('reminders.index');
    }

    public function toggleActive(StudyReminder $reminder)
    {
        $reminder->update(['is_active' => !$reminder->is_active]);
        return redirect()->route('reminders.index');
    }
}
