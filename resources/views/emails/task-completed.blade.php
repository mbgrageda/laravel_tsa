<!doctype html><html><body style="font-family:Arial;background:#f1f5f9;padding:24px;color:#1e293b">
<div style="max-width:600px;margin:auto;background:white;padding:32px;border-radius:12px"><h1 style="color:#15803d">Task completed!</h1>
<p>The following task has been marked as done:</p><h2>{{ $task->title }}</h2>
@if($task->description)<p>{{ $task->description }}</p>@endif
@if($task->due_date)<p>Due date: {{ $task->due_date->format('F d, Y') }}</p>@endif
<p style="color:#64748b">Automated notification from Tasks for Today.</p></div></body></html>
