<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
    
class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $tasks = Task::where('user_id', auth()->id());

        if ($request->search) {
            $tasks->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->status) {
            $tasks->where('status', $request->status);
        }

        if ($request->priority) {
            $tasks->where('priority', $request->priority);
        }

        $tasks = $tasks->latest()->get();

        $totalTasks = Task::where('user_id', auth()->id())->count();

        $completedTasks = Task::where('user_id', auth()->id())->where('status', 'selesai')->count();

        $pendingTasks = Task::where('user_id', auth()->id())->where('status', 'belum')->count();

        return view('tasks.index', compact(
            'tasks',
            'totalTasks',
            'completedTasks',
            'pendingTasks'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Task::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'deadline' => $request->deadline,
            'status' => 'belum',
        ]);

        return redirect()->route('tasks.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'deadline' => $request->deadline,
        ]);

        return redirect()->route('tasks.index');
    }
    public function toggleStatus(Task $task)
    {
        $task->update([
            'status' => $task->status === 'belum'
                ? 'selesai'
                : 'belum'
        ]);

        return redirect()->route('tasks.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index');
    }
}
