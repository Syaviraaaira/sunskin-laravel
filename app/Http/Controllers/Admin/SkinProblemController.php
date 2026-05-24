<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SkinProblem;
use Illuminate\Http\Request;

class SkinProblemController extends Controller
{
    public function index()
    {
        $problems = SkinProblem::latest()->paginate(10);
        return view('admin.problems.index', compact('problems'));
    }

    public function create()
    {
        return view('admin.problems.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'problem_name' => 'required|string|max:255|unique:skin_problems,problem_name',
            'description' => 'nullable|string',
        ]);

        SkinProblem::create($validated);

        return redirect()->route('admin.problems.index')->with('success', 'Skin Problem created successfully.');
    }

    public function edit(SkinProblem $problem)
    {
        $problems = SkinProblem::latest()->paginate(10);
        return view('admin.problems.index', compact('problem', 'problems'));
    }

    public function update(Request $request, SkinProblem $problem)
    {
        $validated = $request->validate([
            'problem_name' => 'required|string|max:255|unique:skin_problems,problem_name,' . $problem->id,
            'description' => 'nullable|string',
        ]);

        $problem->update($validated);

        return redirect()->route('admin.problems.index')->with('success', 'Skin Problem updated successfully.');
    }

    public function destroy(SkinProblem $problem)
    {
        $problem->delete();
        return redirect()->route('admin.problems.index')->with('success', 'Skin Problem deleted successfully.');
    }
}
