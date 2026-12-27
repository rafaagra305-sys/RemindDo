<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::where('user_id', Auth::id());

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('urgency') && in_array($request->urgency, ['low', 'medium', 'high'])) {
            $query->where('urgency_level', $request->urgency);
        }

        if ($request->filled('status') && in_array($request->status, ['todo', 'in_progress', 'done'])) {
            $query->where('status', $request->status);
        }

        $sort = $request->get('sort', 'default');
        match ($sort) {
            'deadline_asc'  => $query->orderBy('deadline', 'asc'),
            'deadline_desc' => $query->orderBy('deadline', 'desc'),
            'urgency_desc'  => $query->orderByRaw("FIELD(urgency_level, 'high', 'medium', 'low')")->orderBy('deadline', 'asc'),
            'newest' => $query->orderBy('created_at', 'desc'),
            default         => $query->orderByRaw("FIELD(status, 'todo', 'in_progress', 'done')")->orderBy('deadline', 'asc'),
        };

        $tasks = $query->get();

        $view = $request->query('view') === 'board' ? 'board' : 'list';

        return view('tasks.index', compact('tasks', 'view'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'         => 'required|string|max:200',
            'description'   => 'nullable|string',
            'urgency_level' => 'required|in:low,medium,high',
            'deadline'      => 'required|date',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'todo';

        Task::create($validated);

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil ditambahkan!');
    }

    public function edit(Task $task)
    {
        abort_if($task->user_id !== Auth::id(), 403);
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        abort_if($task->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'title'         => 'required|string|max:200',
            'description'   => 'nullable|string',
            'urgency_level' => 'required|in:low,medium,high',
            'status'        => 'nullable|in:todo,in_progress,done',
            'deadline'      => 'required|date',
        ]);

        if (($validated['status'] ?? $task->status) === 'done' && !$task->completed_at) {
            $validated['completed_at'] = now();
        } elseif (($validated['status'] ?? $task->status) !== 'done') {
            $validated['completed_at'] = null;
        }

        $task->update($validated);

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil diperbarui!');
    }

    public function destroy(Task $task)
    {
        abort_if($task->user_id !== Auth::id(), 403);
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil dihapus!');
    }

    public function toggle(Task $task)
    {
        abort_if($task->user_id !== Auth::id(), 403);

        $isDone = $task->status === 'done';
        $task->update([
            'status'       => $isDone ? 'todo' : 'done',
            'completed_at' => $isDone ? null : now(),
        ]);

        return back()->with('success', 'Status tugas diperbarui!');
    }
}
