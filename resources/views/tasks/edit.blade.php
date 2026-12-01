@extends('layouts.tasks') @section('title','Edit Task') @section('content')
<div class="mx-auto max-w-3xl rounded-2xl bg-white p-8 shadow"><h1 class="mb-6 text-3xl font-bold">Edit Task</h1>
<form method="POST" action="{{ route('tasks.update',$task) }}">@csrf @method('PUT') @include('tasks._form')
<div class="mt-6 flex gap-3"><button class="rounded bg-blue-600 px-5 py-2 text-white">Update Task</button><a class="rounded bg-slate-100 px-5 py-2" href="{{ route('tasks.index') }}">Cancel</a></div></form></div>@endsection
