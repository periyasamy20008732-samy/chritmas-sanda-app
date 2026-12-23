@extends('layouts.dashboard')
@section('title', 'View Sanda')

@section('content')

@if (session('info'))
    <div class="mb-4 rounded-xl bg-indigo-100 px-4 py-3 text-sm text-indigo-700">
        {{ session('info') }}
    </div>
@endif

@if (session('success'))
    <div class="mb-4 rounded-xl bg-emerald-100 px-4 py-3 text-sm text-emerald-700">
        {{ session('success') }}
    </div>
@endif

@if (session('warning'))
    <div class="mb-4 rounded-xl bg-amber-100 px-4 py-3 text-sm text-amber-700">
        {{ session('warning') }}
    </div>
@endif

<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <h2 class="text-xl font-bold">My Sanda List</h2>
    @if ($sandas->total() === 0)
    <a href="{{ route('sanda.select') }}"
       class="rounded-xl bg-[linear-gradient(135deg,#6366f1,#ec4899)] px-4 py-2 text-sm font-semibold text-white transition hover:shadow-lg">
        + Select Sanda
    </a>
    @endif
</div>

<div class="overflow-hidden rounded-2xl bg-white shadow">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[520px] text-left text-sm">
            <thead class="bg-indigo-50 text-indigo-700">
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">Employee</th>
                    <th class="px-4 py-3">Employee ID</th>
                    <th class="px-4 py-3">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($sandas as $sanda)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">{{ $sandas->firstItem() + $loop->index }}</td>
                        <td class="px-4 py-3 font-semibold">{{ $sanda->employee->name }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $sanda->employee->employee_code }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $sanda->created_at->format('d M Y, h:i A') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-10 text-center text-gray-500">
                            No sanda selected yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">{{ $sandas->links() }}</div>
@endsection