@extends('layouts.app')
@section('title', 'Login')

@section('content')
<div class="flex min-h-[calc(100vh-2rem)] items-center justify-center">
    <div class="w-full max-w-md rounded-3xl bg-white p-6 text-center shadow-2xl sm:p-8">

        <div class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-full bg-[linear-gradient(135deg,#6366f1,#ec4899)] text-3xl">
            👤
        </div>
        <h2 class="text-2xl font-bold">Welcome Back</h2>
        <p class="mb-6 mt-1 text-sm text-gray-500">Login with your employee details</p>

        @if ($errors->any())
            <div class="mb-4 rounded-xl bg-red-100 px-4 py-3 text-left text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4 text-left">
            @csrf

            <div>
                <label class="mb-1.5 block text-sm font-semibold">Employee Code</label>
                <input type="text" name="employee_code" value="{{ old('employee_code') }}"
                       placeholder="e.g. EMP001" required autofocus
                       class="w-full rounded-xl border-2 border-gray-200 px-4 py-3 text-base outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
            </div>

           <div>
    <label class="mb-1.5 block text-sm font-semibold">Password</label>
    <input type="password" name="password" placeholder="Enter your password" required
           class="w-full rounded-xl border-2 border-gray-200 px-4 py-3 text-base outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
</div>

            <button type="submit"
                    class="w-full rounded-xl bg-[linear-gradient(135deg,#6366f1,#ec4899)] px-5 py-3 font-semibold text-white transition hover:-translate-y-0.5 hover:shadow-lg">
                Login
            </button>
        </form>
    </div>
</div>
@endsection