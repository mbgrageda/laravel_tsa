@extends('layouts.tasks') @section('title','Welcome') @section('content')
<section class="rounded-2xl bg-white p-10 shadow"><p class="font-semibold uppercase tracking-widest text-blue-600">Plan • Track • Complete</p>
<h1 class="my-4 text-4xl font-bold">Welcome to Tasks for Today</h1><p class="mb-7 max-w-2xl text-lg text-slate-600">Organize daily work, track progress, and stay on top of deadlines.</p>
<a class="rounded bg-blue-600 px-5 py-3 text-white" href="{{ route('tasks.index') }}">View Task List</a></section>@endsection
