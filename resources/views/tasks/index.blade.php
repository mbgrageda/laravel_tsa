@extends('layouts.tasks') @section('title','Task List') @section('content')
<div class="mb-6 flex flex-wrap items-center justify-between"><div><h1 class="text-3xl font-bold">Task List</h1><p class="text-slate-500">View current tasks and their progress.</p></div>
@auth<a class="rounded bg-blue-600 px-4 py-2 text-white" href="{{ route('tasks.create') }}">+ Create Task</a>@else<a href="{{ route('login') }}">Log in to manage tasks</a>@endauth</div>
<div class="overflow-hidden rounded-xl bg-white shadow"><div class="overflow-x-auto"><table class="w-full text-left text-sm">
<thead class="bg-slate-50"><tr><th class="p-4">Task</th><th class="p-4">Due Date</th><th class="p-4">Status</th><th class="p-4">Actions</th></tr></thead><tbody class="divide-y">
@forelse($tasks as $task)<tr><td class="p-4"><b>{{ $task->title }}</b><p class="text-slate-500">{{ $task->description }}</p></td>
<td class="p-4">{{ $task->due_date?->format('M d, Y') ?? '—' }}</td><td class="p-4">{{ ucfirst($task->status) }}</td><td class="p-4">
@auth<a class="text-blue-600" href="{{ route('tasks.edit',$task) }}">Edit</a>
<form class="inline" method="POST" action="{{ route('tasks.destroy',$task) }}" onsubmit="return confirm('Archive this task?')">@csrf @method('DELETE') <button class="ml-3 text-red-600">Archive</button></form>
@else<span class="text-slate-400">Login required</span>@endauth</td></tr>
@empty<tr><td colspan="4" class="p-8 text-center text-slate-500">No active tasks found.</td></tr>@endforelse
</tbody></table></div><div class="p-4">{{ $tasks->links() }}</div></div>@endsection
