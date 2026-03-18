<?php
namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function index(): View
    {
        $subjects = Subject::withCount('activities')->get();
        return view('subjects.index', compact('subjects'));
    }

    public function create(): View
    {
        return view('subjects.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'teacher'  => 'nullable|string|max:255',
            'schedule' => 'nullable|string|max:255',
        ]);

        Subject::create($validated);
        return redirect()->route('subjects.index')->with('success', 'Materia creada correctamente.');
    }

    public function show(Subject $subject): View
    {
        $activities = $subject->activities()->orderBy('date', 'desc')->get();
        $average    = $subject->averageGrade();
        return view('subjects.show', compact('subject', 'activities', 'average'));
    }

    public function edit(Subject $subject): View
    {
        return view('subjects.edit', compact('subject'));
    }

    public function update(Request $request, Subject $subject): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'teacher'  => 'nullable|string|max:255',
            'schedule' => 'nullable|string|max:255',
        ]);

        $subject->update($validated);
        return redirect()->route('subjects.index')->with('success', 'Materia actualizada.');
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        $subject->delete();
        return redirect()->route('subjects.index')->with('success', 'Materia eliminada.');
    }
}