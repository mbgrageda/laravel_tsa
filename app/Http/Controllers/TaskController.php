<?php
namespace App\Http\Controllers;
use App\Mail\TaskCompletedMail;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class TaskController extends Controller
{
    public function index() { $tasks = Task::active()->latest()->paginate(10); return view('tasks.index', compact('tasks')); }
    public function create() { return view('tasks.create'); }

    public function store(Request $request) {
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'description' => ['nullable','string','max:5000'],
            'due_date' => ['nullable','date'],
            'status' => ['required','in:pending,done'],
        ]);
        $task = Task::create($data + ['is_archived' => false]);
        return redirect()->route('tasks.index')->with('success','Task created successfully.');
    }

    public function edit(Task $task) {
        abort_if($task->is_archived, 404);
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task) {
        abort_if($task->is_archived, 404);
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'description' => ['nullable','string','max:5000'],
            'due_date' => ['nullable','date'],
            'status' => ['required','in:pending,done'],
        ]);
        $becameDone = $task->status !== 'done' && $data['status'] === 'done';
        $task->update($data);
        if ($becameDone) $this->notifyCompleted($task);
        return redirect()->route('tasks.index')->with('success','Task updated successfully.');
    }

    public function destroy(Task $task) {
        abort_if($task->is_archived, 404);
        $task->update(['is_archived' => true]);
        return redirect()->route('tasks.index')->with('success','Task archived successfully.');
    }

    private function notifyCompleted(Task $task): void {
        $recipient = config('tasks.notification_recipient');
        if ($recipient) Mail::to($recipient)->send(new TaskCompletedMail($task));
    }
}
