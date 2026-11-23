<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CalendarEventController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:2', 'max:120'],
            'subject' => ['nullable', 'string', 'max:60'],
            'starts_at' => ['required', 'date', 'after:now'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'meeting_url' => ['nullable', 'url', 'regex:/^https:\/\//i', 'max:2048'],
        ], ['meeting_url.regex' => 'El enlace debe comenzar con https://.']);

        $validated['kind'] = $request->user()->isTeacher() ? 'planning' : 'study';
        $request->user()->calendarEvents()->create($validated);

        return redirect()->route('dashboard', ['vista' => 'calendar'])
            ->with('status', 'La actividad virtual se añadió a tu calendario.');
    }

    public function destroy(Request $request, int $event): RedirectResponse
    {
        $request->user()->calendarEvents()->findOrFail($event)->delete();

        return redirect()->route('dashboard', ['vista' => 'calendar'])->with('status', 'La actividad se eliminó.');
    }
}
