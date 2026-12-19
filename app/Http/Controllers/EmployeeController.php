<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        // all employees except the logged-in person
        $employees = User::where('id', '!=', $request->user()->id)
            ->orderBy('name')
            ->get(['id', 'name', 'employee_code', 'sanda_id']);

        return view('employees.index', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => [
                'required',
                'exists:users,id',
                Rule::notIn([$request->user()->id]), // can't pick yourself
            ],
        ]);

        // save the selection here

        return back()->with('success', 'Saved successfully.');
    }
}
