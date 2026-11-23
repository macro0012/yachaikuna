<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use App\Models\Booking;
use App\Models\StudyClass;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __invoke(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'subject' => ['nullable', Rule::in(['Matemática', 'Comunicación', 'Inglés', 'Física', 'Química', 'Historia', 'Biología', 'Otro'])],
            'grade' => ['nullable', Rule::in(['1', '2', '3', '4', '5', 'Primaria', 'Preuniversitario'])],
        ]);

        $classes = StudyClass::query()
            ->with('teacher')
            ->withCount('confirmedBookings')
            ->where('is_published', true)
            ->where('starts_at', '>=', now())
            ->when(isset($filters['subject']), fn ($query) => $query->where('subject', $filters['subject']))
            ->when(isset($filters['grade']), fn ($query) => $query->where('grade', $filters['grade']))
            ->when(isset($filters['q']), function ($query) use ($filters) {
                $term = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $filters['q']).'%';
                $query->where(fn ($subquery) => $subquery
                    ->where('title', 'like', $term)
                    ->orWhere('subject', 'like', $term)
                    ->orWhere('description', 'like', $term)
                    ->orWhereHas('teacher', fn ($teacher) => $teacher->where('name', 'like', $term)));
            })
            ->orderBy('starts_at')
            ->take(12)
            ->get();

        return view('landing', [
            'classes' => $classes,
            'resources' => Resource::query()->where('is_published', true)->latest()->take(6)->get(),
            'teacherCount' => User::where('role', 'teacher')->count(),
            'studentCount' => User::where('role', 'student')->count(),
            'classCount' => StudyClass::where('is_published', true)->count(),
            'bookingCount' => Booking::where('status', 'confirmed')->count(),
            'savedClassIds' => $request->user()?->isStudent()
                ? $request->user()->bookmarks()->pluck('study_class_id')->all()
                : [],
            'openAuth' => $request->query('acceso'),
        ]);
    }
}
