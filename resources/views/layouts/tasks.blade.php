<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title','Tasks for Today')</title>@vite(['resources/css/app.css','resources/js/app.js'])</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
<nav class="bg-slate-900 text-white"><div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4">
<a class="text-xl font-bold" href="{{ route('welcome') }}">Tasks for Today</a>
<div class="flex items-center gap-4 text-sm"><a href="{{ route('tasks.index') }}">Task List</a><a href="{{ route('about') }}">About</a>
@auth<a href="{{ route('profile.edit') }}">Profile</a><form method="POST" action="{{ route('logout') }}">@csrf<button>Log out</button></form>
@else<a href="{{ route('login') }}">Log in</a><a href="{{ route('register') }}">Register</a>@endauth</div></div></nav>
<main class="mx-auto max-w-6xl px-5 py-8">
@if(session('success'))<div class="mb-5 rounded bg-green-50 p-3 text-green-800">{{ session('success') }}</div>@endif
@if($errors->any())<div class="mb-5 rounded bg-red-50 p-3 text-red-800"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('content')</main></body></html>
