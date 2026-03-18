<?php
namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ActivityController extends Controller
{
    private array $types = ['tarea', 'actividad', 'quiz', 'examen_parcial', 'otro'];

    public function create(Subject $subject): View
    {
        return view('activities.create', ['subject' => $subject, 'types' => $this->types]);
    }

    public function store(Request $request, Subject $subject): RedirectResponse
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'type'  => 'required|in:tarea,actividad,quiz,examen_parcial,otro',
            'grade' => 'required|numeric|min:0|max:100',
            'date'  => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $subject->activities()->create($validated);
        return redirect()->route('subjects.show', $subject)->with('success', 'Actividad registrada.');
    }

    public function edit(Subject $subject, Activity $activity): View
    {
        return view('activities.edit', ['subject' => $subject, 'activity' => $activity, 'types' => $this->types]);
    }

    public function update(Request $request, Subject $subject, Activity $activity): RedirectResponse
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'type'  => 'required|in:tarea,actividad,quiz,examen_parcial,otro',
            'grade' => 'required|numeric|min:0|max:100',
            'date'  => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $activity->update($validated);
        return redirect()->route('subjects.show', $subject)->with('success', 'Actividad actualizada.');
    }

    public function destroy(Subject $subject, Activity $activity): RedirectResponse
    {
        $activity->delete();
        return redirect()->route('subjects.show', $subject)->with('success', 'Actividad eliminada.');
    }
}