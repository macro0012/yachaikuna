<?php

namespace App\Http\Controllers;

use App\Models\StudyClass;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookmarkController extends Controller
{
    public function toggle(Request $request, StudyClass $studyClass): JsonResponse
    {
        abort_unless($request->user()->isStudent(), 403, 'Solo estudiantes pueden guardar clases.');

        $bookmark = $request->user()->bookmarks()->where('study_class_id', $studyClass->id)->first();
        if ($bookmark) {
            $bookmark->delete();
            return response()->json(['saved' => false, 'message' => 'Clase quitada de guardadas.']);
        }

        if (! $studyClass->is_published || $studyClass->starts_at->isPast()) {
            return response()->json(['message' => 'Esta clase ya no está disponible.'], 404);
        }

        $request->user()->bookmarks()->create(['study_class_id' => $studyClass->id]);
        return response()->json(['saved' => true, 'message' => 'Clase guardada en tu aula.']);
    }
}
