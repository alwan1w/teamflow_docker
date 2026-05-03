<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    public function store(Request $request, Project $project): RedirectResponse
    {
        Gate::authorize('update', $project);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:todo,in_progress,review,done'],
            'priority' => ['required', 'in:low,medium,high'],
            'due_date' => ['nullable', 'date'],
        ]);

        $project->tasks()->create($validated);

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Task berhasil dibuat.');
    }

    public function update(Request $request, Project $project, Task $task): RedirectResponse
    {
        Gate::authorize('update', $project);

        abort_unless($task->project_id === $project->id, 404);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:todo,in_progress,review,done'],
            'priority' => ['required', 'in:low,medium,high'],
            'due_date' => ['nullable', 'date'],
        ]);

        $task->update($validated);

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Task berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Project $project, Task $task): RedirectResponse
    {
        Gate::authorize('update', $project);

        abort_unless($task->project_id === $project->id, 404);

        $validated = $request->validate([
            'status' => ['required', 'in:todo,in_progress,review,done'],
        ]);

        $task->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Status task berhasil diperbarui.');
    }

    public function destroy(Project $project, Task $task): RedirectResponse
    {
        Gate::authorize('update', $project);

        abort_unless($task->project_id === $project->id, 404);

        $task->delete();

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'Task berhasil dihapus.');
    }
}
