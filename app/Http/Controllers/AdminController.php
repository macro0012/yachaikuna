<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscription;
use App\Models\Resource;
use App\Models\StudyClass;
use App\Models\TeacherApplication;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $studentCount = User::where('role', 'student')->count();
        $teacherCount = User::where('role', 'teacher')->count();
        $unverifiedTeachers = User::where('role', 'teacher')->where('is_verified', false)->count();
        $monthStart = now()->startOfMonth()->subMonths(5);
        $monthEnd = now()->startOfMonth()->addMonth();
        $registrationCounts = User::query()
            ->whereIn('role', ['student', 'teacher'])
            ->where('created_at', '>=', $monthStart)
            ->where('created_at', '<', $monthEnd)
            ->get(['created_at'])
            ->groupBy(fn (User $user) => $user->created_at->format('Y-m'))
            ->map(fn ($users) => $users->count());

        $monthlyRegistrations = collect(range(0, 5))->map(function (int $offset) use ($monthStart, $registrationCounts) {
            $month = $monthStart->copy()->addMonths($offset);

            return [
                'label' => ucfirst($month->locale('es')->translatedFormat('M')),
                'count' => (int) $registrationCounts->get($month->format('Y-m'), 0),
            ];
        });

        $resourceSubjects = Resource::query()
            ->pluck('subject')
            ->countBy()
            ->sortDesc()
            ->take(5)
            ->map(fn (int $count, string $subject) => ['subject' => $subject, 'count' => $count])
            ->values();

        return view('admin.dashboard', [
            'admin' => request()->user(),
            'userCount' => $studentCount + $teacherCount,
            'studentCount' => $studentCount,
            'teacherCount' => $teacherCount,
            'unverifiedTeachers' => $unverifiedTeachers,
            'verifiedTeacherCount' => max($teacherCount - $unverifiedTeachers, 0),
            'monthlyRegistrations' => $monthlyRegistrations,
            'maxMonthlyRegistrations' => max($monthlyRegistrations->max('count'), 1),
            'resourceSubjects' => $resourceSubjects,
            'maxResourceSubjectCount' => max($resourceSubjects->max('count'), 1),
            'pendingApplications' => TeacherApplication::where('status', 'pending')->count(),
            'classCount' => StudyClass::where('is_published', true)->count(),
            'pendingClasses' => StudyClass::where('is_published', false)->count(),
            'bookingCount' => DB::table('bookings')->where('status', 'confirmed')->count(),
            'cancelledBookingCount' => DB::table('bookings')->where('status', 'cancelled')->count(),
            'resourceCount' => Resource::count(),
            'users' => User::query()->whereIn('role', ['student', 'teacher'])->with('teacherApplication')->latest()->paginate(20, ['*'], 'users_page'),
            'classes' => StudyClass::query()->with('teacher')->withCount('confirmedBookings')->latest()->paginate(20, ['*'], 'classes_page'),
            'resources' => Resource::query()->with('owner')->latest()->paginate(20, ['*'], 'resources_page'),
            'subscriptions' => NewsletterSubscription::query()->latest()->paginate(20, ['*'], 'subscriptions_page'),
            'applications' => TeacherApplication::query()->with(['user', 'files', 'reviewer'])->latest()->paginate(15, ['*'], 'applications_page'),
        ]);
    }

    public function reviewTeacherApplication(Request $request, TeacherApplication $application): RedirectResponse
    {
        abort_unless($application->user->isTeacher(), 404);
        $validated = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected'])],
            'review_notes' => ['nullable', 'string', 'max:2000', Rule::requiredIf($request->input('status') === 'rejected')],
        ], ['review_notes.required' => 'Explica brevemente qué debe corregir la persona docente.']);

        $approved = $validated['status'] === 'approved';
        if ($approved && ! $application->files()->exists()) {
            return back()->withErrors(['application' => 'No se puede aprobar una solicitud sin archivos de evidencia.']);
        }
        DB::transaction(function () use ($request, $application, $validated, $approved) {
            $application->update([
                'status' => $validated['status'],
                'review_notes' => $validated['review_notes'] ?? null,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);
            $application->user()->update(['is_verified' => $approved]);

            if (! $approved) {
                foreach ($application->user->studyClasses()->get() as $class) {
                    $class->update(['is_published' => false]);
                    $class->bookings()->where('status', 'confirmed')->update(['status' => 'cancelled']);
                }
            }
        });

        return back()->with('status', $approved
            ? "El perfil de {$application->user->name} fue aprobado."
            : "La solicitud de {$application->user->name} fue rechazada; podrá reenviar evidencias.");
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate(['role' => ['required', Rule::in(['student', 'teacher', 'admin'])]]);
        $nextRole = $validated['role'];

        if ($user->is($request->user()) && $nextRole !== 'admin') {
            return back()->withErrors(['role' => 'No puedes quitarte tu propio acceso de administrador.']);
        }

        if ($user->isAdmin() && $nextRole !== 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->withErrors(['role' => 'Debe existir al menos una cuenta administradora.']);
        }

        $wasTeacher = $user->isTeacher();
        DB::transaction(function () use ($request, $user, $nextRole, $wasTeacher) {
            if ($user->isTeacher() && $nextRole !== 'teacher') {
                $classes = $user->studyClasses()->get();
                foreach ($classes as $class) {
                    $class->update(['is_published' => false]);
                    $class->bookings()->where('status', 'confirmed')->update(['status' => 'cancelled']);
                }
                $user->update(['is_verified' => false]);
                $user->teacherApplication()?->update([
                    'status' => 'rejected',
                    'review_notes' => 'El rol de la cuenta cambió y la aprobación docente fue retirada.',
                    'reviewed_by' => $request->user()->id,
                    'reviewed_at' => now(),
                ]);
            }
            if ($nextRole === 'teacher' && ! $wasTeacher) {
                $user->update(['is_verified' => false]);
            }
            $user->update(['role' => $nextRole]);

            if ($nextRole === 'teacher' && ! $wasTeacher) {
                $application = $user->teacherApplication;
                $applicationData = [
                    'document_type' => $application?->document_type ?: 'otro',
                    'statement' => $application?->statement ?: 'Solicitud creada desde el panel de administración.',
                    'status' => 'rejected',
                    'reviewed_by' => $request->user()->id,
                    'reviewed_at' => now(),
                    'review_notes' => 'Adjunta evidencias docentes para solicitar aprobación.',
                ];
                if ($application) {
                    $application->update($applicationData);
                } else {
                    $user->teacherApplication()->create($applicationData);
                }
            }
        });

        return back()->with('status', "El rol de {$user->name} se actualizó.");
    }

    public function toggleTeacherVerification(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->isTeacher(), 422, 'Solo se pueden verificar perfiles docentes.');
        if ($user->teacherApplication) {
            return back()->withErrors(['verification' => 'Gestiona esta verificación desde la solicitud docente.']);
        }
        $verified = ! $user->is_verified;
        DB::transaction(function () use ($user, $verified) {
            $user->update(['is_verified' => $verified]);
            if (! $verified) {
                foreach ($user->studyClasses()->get() as $class) {
                    $class->update(['is_published' => false]);
                    $class->bookings()->where('status', 'confirmed')->update(['status' => 'cancelled']);
                }
            }
        });

        return back()->with('status', $verified ? 'Perfil docente verificado.' : 'Se retiró la verificación y se pausaron sus clases.');
    }

    public function destroyUser(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 403, 'No puedes eliminar tu propia cuenta administradora.');

        if ($user->isAdmin() && User::where('role', 'admin')->count() <= 1) {
            return back()->withErrors(['admin' => 'Debe existir al menos una cuenta administradora.']);
        }

        $name = $user->name;
        $application = $user->teacherApplication()->with('files')->first();
        foreach ($application?->files ?? [] as $file) {
            Storage::disk('local')->delete($file->path);
        }
        $user->delete();

        return back()->with('status', "Se eliminó la cuenta de {$name} y sus datos asociados.");
    }

    public function updateClassStatus(Request $request, StudyClass $studyClass): RedirectResponse
    {
        $validated = $request->validate(['is_published' => ['required', 'boolean']]);
        $publish = (bool) $validated['is_published'];

        DB::transaction(function () use ($studyClass, $publish) {
            $studyClass->update(['is_published' => $publish]);
            if (! $publish) {
                $studyClass->bookings()->where('status', 'confirmed')->update(['status' => 'cancelled']);
            }
        });

        return back()->with('status', $publish ? 'Clase publicada.' : 'Clase retirada; sus reservas fueron canceladas.');
    }

    public function updateResourceStatus(Request $request, Resource $resource): RedirectResponse
    {
        $validated = $request->validate(['is_published' => ['required', 'boolean']]);
        $resource->update(['is_published' => (bool) $validated['is_published']]);

        return back()->with('status', $resource->is_published ? 'Recurso visible para la comunidad.' : 'Recurso oculto.');
    }

    public function destroyResource(Resource $resource): RedirectResponse
    {
        if ($resource->file_path) {
            Storage::disk('public')->delete($resource->file_path);
        }
        $resource->delete();

        return back()->with('status', 'El recurso se eliminó.');
    }

    public function destroySubscription(NewsletterSubscription $subscription): RedirectResponse
    {
        $subscription->delete();

        return back()->with('status', 'Se eliminó la suscripción al boletín.');
    }
}
