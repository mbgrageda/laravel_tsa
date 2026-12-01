<div class="space-y-4"><div><label class="mb-1 block font-semibold">Task Title *</label>
<input name="title" required maxlength="255" value="{{ old('title',$task->title ?? '') }}" class="w-full rounded border-slate-300"></div>
<div><label class="mb-1 block font-semibold">Description</label><textarea name="description" rows="4" class="w-full rounded border-slate-300">{{ old('description',$task->description ?? '') }}</textarea></div>
<div class="grid gap-4 sm:grid-cols-2"><div><label class="mb-1 block font-semibold">Due Date</label>
<input type="date" name="due_date" value="{{ old('due_date',isset($task) && $task->due_date ? $task->due_date->format('Y-m-d') : '') }}" class="w-full rounded border-slate-300"></div>
<div><label class="mb-1 block font-semibold">Status *</label><select name="status" class="w-full rounded border-slate-300">
<option value="pending" @selected(old('status',$task->status ?? 'pending')==='pending')>Pending</option>
<option value="done" @selected(old('status',$task->status ?? 'pending')==='done')>Done</option></select></div></div></div>
