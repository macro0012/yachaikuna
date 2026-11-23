<?php

namespace App\Http\Controllers;

use App\Models\StudyTask;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudyTaskController extends Controller
{
    public function sync(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tasks' => ['required', 'array', 'min:1', 'max:100'],
            'tasks.*.id' => ['required', 'integer', 'distinct'],
            'tasks.*.completed' => ['required', 'boolean'],
        ]);

        $removed = 0;
        DB::transaction(function () use ($request, $validated, &$removed) {
            foreach ($validated['tasks'] as $item) {
                $task = $request->user()->tasks()->findOrFail($item['id']);
                if ($item['completed']) {
                    $task->delete();
                    $removed++;
                } else {
                    $task->update(['completed' => false]);
                }
            }
        });

        return response()->json([
            'message' => $removed
                ? "Se retiraron {$removed} tarea(s) completada(s) de tus pendientes."
                : 'Tus cambios se aplicaron correctamente.',
            'removed' => $removed,
            'remaining' => $request->user()->tasks()->count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:2', 'max:160'],
            'subject' => ['nullable', 'string', 'max:60'],
            'due_at' => ['nullable', 'date'],
        ]);

        $request->user()->tasks()->create($validated);

        return redirect()->route('dashboard', ['vista' => 'tools'])->with('status', 'La tarea quedó guardada.');
    }

    public function update(Request $request, StudyTask $task): RedirectResponse
    {
        abort_unless($task->user_id === $request->user()->id, 403);
        $validated = $request->validate(['completed' => ['required', 'boolean']]);
        if ($validated['completed']) {
            $task->delete();
            return back()->with('status', 'La tarea completada se retiró de tus pendientes.');
        }

        $task->update(['completed' => false]);

        return back()->with('status', 'Se actualizó tu lista de tareas.');
    }

    public function destroy(Request $request, StudyTask $task): RedirectResponse
    {
        abort_unless($task->user_id === $request->user()->id, 403);
        $task->delete();

        return back()->with('status', 'La tarea se eliminó.');
    }
}
