<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TaskReminder;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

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
            'urgency_desc'  => $query->orderByRaw("CASE urgency_level WHEN 'high' THEN 1 WHEN 'medium' THEN 2 WHEN 'low' THEN 3 ELSE 4 END")->orderBy('deadline', 'asc'),
            'newest'        => $query->orderBy('created_at', 'desc'),
            default         => $query->orderByRaw("CASE status WHEN 'todo' THEN 1 WHEN 'in_progress' THEN 2 WHEN 'done' THEN 3 ELSE 4 END")->orderBy('deadline', 'asc'),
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
            'reminder_type' => 'nullable|in:1_hour_before,3_hours_before,1_day_before,custom',
            'remind_at'     => 'required_if:reminder_type,custom|nullable|date|after:now',
            'attachment'    => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
            
        ]);
        if ($request->hasFile('attachment')) {
        $file = $request->file('attachment');
        $validated['attachment_path'] = $file->store('attachments', 'local');
        $validated['attachment_name'] = $file->getClientOriginalName();
}

        $remindAt = $this->resolveRemindAt(
            $validated['reminder_type'] ?? null,
            $validated['deadline'],
            $validated['remind_at'] ?? null
        );

        if ($remindAt && $remindAt->isPast()) {
            return back()
                ->withInput()
                ->withErrors(['reminder_type' => 'Waktu pengingat yang dipilih sudah terlewat dari waktu sekarang.']);
        }

        $task = Task::create([
        'user_id'         => Auth::id(),
        'title'           => $validated['title'],
        'description'     => $validated['description'] ?? null,
        'urgency_level'   => $validated['urgency_level'],
        'deadline'        => $validated['deadline'],
        'status'          => 'todo',
        'attachment_path' => $validated['attachment_path'] ?? null,
        'attachment_name' => $validated['attachment_name'] ?? null,
        ]);

        $this->syncReminder($task, $validated['reminder_type'] ?? null, $remindAt);

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil ditambahkan!');
    }

    public function edit(Task $task)
    {
        abort_if($task->user_id !== Auth::id(), 403);
        $task->load('reminder');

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
            'reminder_type' => 'nullable|in:1_hour_before,3_hours_before,1_day_before,custom',
            'remind_at'     => 'required_if:reminder_type,custom|nullable|date|after:now',
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
        ]);
        if ($request->hasFile('attachment')) {
            // Hapus file lama kalau ada
            if ($task->attachment_path && Storage::disk('local')->exists($task->attachment_path)) {
                Storage::disk('local')->delete($task->attachment_path);
            }

            $file = $request->file('attachment');
            $validated['attachment_path'] = $file->store('attachments', 'local');
            $validated['attachment_name'] = $file->getClientOriginalName();
        }

        $remindAt = $this->resolveRemindAt(
            $validated['reminder_type'] ?? null,
            $validated['deadline'],
            $validated['remind_at'] ?? null
        );

        if ($remindAt && $remindAt->isPast()) {
            return back()
                ->withInput()
                ->withErrors(['reminder_type' => 'Waktu pengingat yang dipilih sudah terlewat dari waktu sekarang.']);
        }

        $taskData = [
            'title'         => $validated['title'],
            'description'   => $validated['description'] ?? null,
            'urgency_level' => $validated['urgency_level'],
            'status'        => $validated['status'] ?? $task->status,
            'deadline'      => $validated['deadline'],
        ];

        if (isset($validated['attachment_path'])) {
            $taskData['attachment_path'] = $validated['attachment_path'];
            $taskData['attachment_name'] = $validated['attachment_name'];
        }

        if ($taskData['status'] === 'done' && !$task->completed_at) {
            $taskData['completed_at'] = now();
        } elseif ($taskData['status'] !== 'done') {
            $taskData['completed_at'] = null;
        }

        $task->update($taskData);

        $this->syncReminder($task, $validated['reminder_type'] ?? null, $remindAt);

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil diperbarui!');
    }

    private function resolveRemindAt(?string $reminderType, string $deadline, ?string $customTime): ?Carbon
    {
        if (!$reminderType) {
            return null;
        }

        if ($reminderType === 'custom') {
            return Carbon::parse($customTime);
        }

        $deadlineCarbon = Carbon::parse($deadline);

        return match ($reminderType) {
            '1_hour_before'  => $deadlineCarbon->copy()->subHour(),
            '3_hours_before' => $deadlineCarbon->copy()->subHours(3),
            '1_day_before'   => $deadlineCarbon->copy()->subDay(),
        };
    }

    private function syncReminder(Task $task, ?string $reminderType, ?Carbon $remindAt): void
    {
        if (!$reminderType || !$remindAt) {
            TaskReminder::where('task_id', $task->id)->delete();
            return;
        }

        TaskReminder::updateOrCreate(
            ['task_id' => $task->id],
            [
                'reminder_type' => $reminderType,
                'remind_at'     => $remindAt,
                'is_sent'       => false,
            ]
        );
    }

    public function destroy(Task $task)
    {
        abort_if($task->user_id !== Auth::id(), 403);

        if ($task->attachment_path && Storage::disk('local')->exists($task->attachment_path)) {
            Storage::disk('local')->delete($task->attachment_path);
        }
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

    public function updateStatus(Request $request, Task $task)
    {
        abort_if($task->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'status' => 'required|in:todo,in_progress,done',
        ]);

        $task->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Status tugas diperbarui.');
    }

    public function downloadAttachment(Task $task)
    {
        abort_if($task->user_id !== auth()->id(), 403);

        if (! $task->attachment_path || ! Storage::disk('local')->exists($task->attachment_path)) {
            return back()->with('error', 'File lampiran tidak ditemukan.');
        }

        return Storage::disk('local')->download(
            $task->attachment_path,
            $task->attachment_name ?? basename($task->attachment_path)
        );
    }

    public function destroyAttachment(Task $task)
    {
        abort_if($task->user_id !== auth()->id(), 403);

        if ($task->attachment_path && Storage::disk('local')->exists($task->attachment_path)) {
            Storage::disk('local')->delete($task->attachment_path);
        }

        $task->update([
            'attachment_path' => null,
            'attachment_name' => null,
        ]);

        return back()->with('success', 'Lampiran berhasil dihapus.');
    }
}

