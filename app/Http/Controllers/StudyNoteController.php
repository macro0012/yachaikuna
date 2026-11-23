<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StudyNoteController extends Controller
{
    public function update(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate(['content' => ['nullable', 'string', 'max:12000']]);
        $request->user()->note()->updateOrCreate(
            ['user_id' => $request->user()->id],
            ['content' => $validated['content'] ?? ''],
        );

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Notas guardadas.']);
        }

        return back()->with('status', 'Tus notas quedaron guardadas.');
    }
}
