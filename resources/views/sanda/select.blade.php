@extends('layouts.dashboard')
@section('title', 'Select Sanda')

@section('content')
@php
    $colors = ['#6366f1', '#ec4899', '#f59e0b', '#10b981', '#06b6d4', '#8b5cf6', '#ef4444'];
@endphp

<div class="rounded-3xl bg-white p-5 shadow sm:p-8">

    <h2 class="text-xl font-bold">Select Employee</h2>
    <p class="mb-5 mt-1 text-sm text-gray-500">Choose one person. The others will be disabled.</p>

    @error('employee_id')
        <div class="mb-4 rounded-xl bg-red-100 px-4 py-3 text-sm text-red-700">{{ $message }}</div>
    @enderror

    <form method="POST" action="{{ route('sanda.store') }}">
        @csrf

       <div class="mb-6 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
    @foreach ($employees as $emp)
        <label class="relative block cursor-pointer">
            <input
                type="radio"
                name="employee_id"
                value="{{ $emp->id }}"
                class="emp-radio peer sr-only"
            >

            <div class="flex flex-col items-center justify-center gap-2 rounded-2xl border-2 border-gray-200 bg-white p-5 transition
                        hover:-translate-y-0.5 hover:border-indigo-300 hover:shadow-lg
                        peer-checked:border-indigo-500 peer-checked:bg-indigo-50 peer-checked:shadow-lg
                        peer-focus-visible:ring-4 peer-focus-visible:ring-amber-400
                        peer-disabled:cursor-not-allowed peer-disabled:opacity-40 peer-disabled:grayscale">

                {{-- Gift Icon --}}
                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-indigo-100 text-3xl">
                    🎁
                </div>

                {{-- Number --}}
                <div class="text-lg font-bold text-indigo-600">
                    {{ $loop->iteration }}
                </div>

            </div>

            {{-- Tick mark --}}
            <span class="absolute right-3 top-3 hidden h-6 w-6 items-center justify-center rounded-full bg-indigo-500 text-sm text-white peer-checked:flex">
                ✓
            </span>
        </label>
    @endforeach
</div>

        <div class="flex flex-wrap gap-3">
            <button type="button" id="resetBtn"
                    class="flex-1 rounded-xl bg-gray-100 px-5 py-3 font-semibold text-gray-700 transition hover:bg-gray-200 sm:flex-none">
                Change selection
            </button>
            <button type="submit" id="submitBtn" disabled
                    class="flex-1 rounded-xl bg-[linear-gradient(135deg,#6366f1,#ec4899)] px-6 py-3 font-semibold text-white transition hover:-translate-y-0.5 hover:shadow-lg disabled:cursor-not-allowed disabled:opacity-50 disabled:hover:translate-y-0 sm:flex-none">
                Save Sanda
            </button>
        </div>
    </form>
</div>

<script>
    const radios = document.querySelectorAll('.emp-radio');
    const submitBtn = document.getElementById('submitBtn');

    radios.forEach(radio => {
        radio.addEventListener('change', () => {
            radios.forEach(r => { if (r !== radio) r.disabled = true; });
            submitBtn.disabled = false;
        });
    });

    document.getElementById('resetBtn').addEventListener('click', () => {
        radios.forEach(r => { r.disabled = false; r.checked = false; });
        submitBtn.disabled = true;
    });
</script>
@endsection