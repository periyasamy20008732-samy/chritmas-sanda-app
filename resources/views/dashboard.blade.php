@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

    <div class="rounded-2xl bg-[linear-gradient(135deg,#6366f1,#8b5cf6)] p-5 text-white shadow-lg">
        <p class="text-sm opacity-80">Other Employees</p>
        <p class="mt-1 text-4xl font-bold">{{ $totalEmployees }}</p>
    </div>

    <div class="rounded-2xl bg-[linear-gradient(135deg,#ec4899,#f59e0b)] p-5 text-white shadow-lg">
        <p class="text-sm opacity-80">My Sanda Selections</p>
        <p class="mt-1 text-4xl font-bold">{{ $mySandas }}</p>
    </div>

    <div class="rounded-2xl bg-[linear-gradient(135deg,#10b981,#06b6d4)] p-5 text-white shadow-lg sm:col-span-2 lg:col-span-1">
        <p class="text-sm opacity-80">Logged in as</p>
        <p class="mt-1 text-2xl font-bold">{{ auth()->user()->name }}</p>
        <p class="text-sm opacity-80">{{ auth()->user()->employee_code }}</p>
    </div>
</div>

<div class="mt-6 grid gap-4 sm:grid-cols-2">
    @if ($mySandas === 0)
    <a href="{{ route('sanda.select') }}"
       class="rounded-2xl bg-white p-6 shadow transition hover:-translate-y-1 hover:shadow-xl">
        <div class="text-3xl">✅</div>
        <h3 class="mt-2 text-lg font-bold">Select Sanda</h3>
        <p class="text-sm text-gray-500">Choose an employee and save.</p>
    </a>
    @else
    <a href="{{ route('sanda.view') }}"
       class="rounded-2xl bg-white p-6 shadow transition hover:-translate-y-1 hover:shadow-xl">
        <div class="text-3xl">📋</div>
        <h3 class="mt-2 text-lg font-bold">View Sanda</h3>
        <p class="text-sm text-gray-500">See your saved selections.</p>
    </a>
    @endif
</div>
@endsection