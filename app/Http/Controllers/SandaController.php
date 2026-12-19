<?php

namespace App\Http\Controllers;

use App\Models\Sanda;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SandaController extends Controller
{
    // Select Sanda page: all employees except the logged-in person
    public function create(Request $request)
    {
        if (Sanda::where('user_id', $request->user()->id)->exists()) {
            return redirect()->route('sanda.view')
                ->with('info', 'You have already selected a Sanda.');
        }

        $employees = User::where('id', '!=', $request->user()->id)->where('role', 'employee')
            ->orderBy('name')
            ->get(['id', 'name', 'employee_code']);

        return view('sanda.select', compact('employees'));
    }

    public function store(Request $request)
    {
        if (Sanda::where('user_id', $request->user()->id)->exists()) {
            return redirect()->route('sanda.view')
                ->with('info', 'You have already selected a Sanda.');
        }

        $data = $request->validate([
            'employee_id' => [
                'required',
                'exists:users,id',
                Rule::notIn([$request->user()->id]),   // can't pick yourself
            ],
        ]);

        Sanda::create([
            'user_id' => $request->user()->id,
            'employee_id' => $data['employee_id'],
        ]);

        return redirect()->route('sanda.view')->with('success', 'Sanda saved successfully.');
    }

    // View Sanda page: the logged-in person's saved selections
    public function index(Request $request)
    {
        $sandas = Sanda::with('employee:id,name,employee_code')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('sanda.view', compact('sandas'));
    }
}
