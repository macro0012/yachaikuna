<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use App\Models\StudyClass;
use App\Models\StudyNote;
use App\Models\TeacherApplication;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        abort_unless($user->isStudent() || $user->isTeacher(), 403);

        if (! $user->tasks_initialized) {
            $defaults = $user->isTeacher()
                ? [
                    ['title' => 'Revisar consultas de estudiantes', 'subject' => 'Comunicación'],
                    ['title' => 'Preparar ejercicios de práctica', 'subject' => 'Material de clase'],
                    ['title' => 'Compartir resumen de la sesión', 'subject' => 'Seguimiento'],
                ]
                : [
                    ['title' => 'Repasar ejercicios de álgebra', 'subject' => 'Matemática'],
                    ['title' => 'Leer el texto de comprensión', 'subject' => 'Comunicación'],
                    ['title' => 'Practicar vocabulario en inglés', 'subject' => 'Inglés'],
                ];

            if ($user->tasks()->count() === 0) {
                foreach ($defaults as $task) {
                    $user->tasks()->create($task);
                }
            }
            $user->update(['tasks_initialized' => true]);
        }

        $note = StudyNote::firstOrCreate(['user_id' => $user->id], ['content' => '']);
        $classes = $user->isTeacher()
            ? $user->studyClasses()->withCount('confirmedBookings')->orderBy('starts_at')->get()
            : StudyClass::query()
                ->with('teacher')
                ->withCount('confirmedBookings')
                ->where('is_published', true)
                ->where('starts_at', '>=', now())
                ->orderBy('starts_at')
                ->limit(9)
                ->get();

        $bookings = $user->isStudent()
            ? $user->bookings()->with('studyClass.teacher')->where('status', 'confirmed')->get()
            : collect();

        $calendarClasses = $user->isTeacher()
            ? $user->studyClasses()->with('teacher')->withCount('confirmedBookings')->get()
            : $bookings->pluck('studyClass')->filter();
        $events = $user->calendarEvents()->orderBy('starts_at')->get();
        $calendarItems = $calendarClasses->map(fn (StudyClass $class) => [
            'id' => 'class-'.$class->id,
            'title' => $class->title,
            'subject' => $class->subject,
            'starts_at' => $class->starts_at->toIso8601String(),
            'ends_at' => $class->starts_at->copy()->addMinutes($class->duration_minutes)->toIso8601String(),
            'url' => $class->meeting_url,
            'kind' => 'class',
        ])->concat($events->map(fn ($event) => [
            'id' => 'event-'.$event->id,
            'title' => $event->title,
            'subject' => $event->subject,
            'starts_at' => $event->starts_at->toIso8601String(),
            'ends_at' => $event->ends_at?->toIso8601String(),
            'url' => $event->meeting_url,
            'delete_url' => route('calendar.destroy', $event),
            'kind' => 'study',
        ]))->values();
        $upcomingItems = $calendarItems
            ->map(function (array $item) {
                $item['starts_at'] = \Illuminate\Support\Carbon::parse($item['starts_at']);
                return $item;
            })
            ->filter(fn (array $item) => $item['starts_at']->isFuture())
            ->sortBy('starts_at')
            ->values();

        return view('dashboard', [
            'user' => $user,
            'teacherApplication' => $user->isTeacher()
                ? TeacherApplication::with(['files', 'reviewer'])->where('user_id', $user->id)->first()
                : null,
            'classes' => $classes,
            'bookings' => $bookings,
            'calendarClasses' => $calendarClasses,
            'events' => $events,
            'calendarItems' => $calendarItems,
            'upcoming' => $upcomingItems->take(4),
            'upcomingCount' => $upcomingItems->count(),
            'tasks' => $user->tasks()->orderBy('completed')->orderBy('due_at')->get(),
            'resources' => Resource::query()->where('is_published', true)->latest()->get(),
            'note' => $note,
            'activeView' => $request->query('vista', 'overview'),
        ]);
    }
}
