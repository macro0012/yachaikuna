<?php

namespace App\Http\Controllers;

use App\Models\StudyClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StudyClassController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isTeacher(), 403, 'Solo docentes pueden publicar clases.');
        if (! $request->user()->is_verified) {
            return back()->withErrors(['verification' => 'Un administrador debe verificar tu perfil antes de que publiques una clase.']);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:4', 'max:120'],
            'subject' => ['required', Rule::in(['Matemática', 'Comunicación', 'Inglés', 'Física', 'Química', 'Historia', 'Biología', 'Otro'])],
            'grade' => ['required', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:3000'],
            'starts_at' => ['required', 'date', 'after:now'],
            'duration_minutes' => ['required', 'integer', 'min:30', 'max:180'],
            'meeting_url' => ['required', 'url', 'regex:/^https:\/\//i', 'max:2048'],
            'capacity' => ['required', 'integer', 'min:1', 'max:60'],
        ], [
            'meeting_url.regex' => 'El enlace de la clase debe comenzar con https://.',
            'starts_at.after' => 'El horario debe ser una fecha futura.',
        ]);

        $request->user()->studyClasses()->create($validated + ['is_published' => true]);

        return redirect()->route('dashboard', ['vista' => 'classes'])
            ->with('status', 'La clase virtual quedó publicada.');
    }

    public function destroy(Request $request, StudyClass $studyClass): RedirectResponse
    {
        abort_unless($request->user()->isTeacher() && $studyClass->teacher_id === $request->user()->id, 403);
        DB::transaction(function () use ($studyClass) {
            $studyClass->update(['is_published' => false]);
            $studyClass->bookings()->where('status', 'confirmed')->update(['status' => 'cancelled']);
        });

        return redirect()->route('dashboard')->with('status', 'La clase dejó de estar publicada.');
    }
}
