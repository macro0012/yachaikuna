<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\StudyClass;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function store(Request $request, StudyClass $studyClass): RedirectResponse|JsonResponse
    {
        abort_unless($request->user()->isStudent(), 403, 'Las reservas están disponibles para estudiantes.');

        try {
            $booking = DB::transaction(function () use ($request, $studyClass) {
                $lockedClass = StudyClass::query()->lockForUpdate()->findOrFail($studyClass->id);

                if (! $lockedClass->is_published || $lockedClass->starts_at->isPast()) {
                    throw ValidationException::withMessages(['class' => 'Esta clase ya no está disponible.']);
                }

                $existing = Booking::query()
                    ->where('study_class_id', $lockedClass->id)
                    ->where('student_id', $request->user()->id)
                    ->first();

                if ($existing?->status === 'confirmed') {
                    throw ValidationException::withMessages(['class' => 'Ya tienes un cupo reservado en esta clase.']);
                }

                $booked = Booking::query()
                    ->where('study_class_id', $lockedClass->id)
                    ->where('status', 'confirmed')
                    ->count();

                if ($booked >= $lockedClass->capacity) {
                    throw ValidationException::withMessages(['class' => 'Ya no quedan cupos disponibles.']);
                }

                if ($existing) {
                    $existing->update(['status' => 'confirmed', 'booked_at' => now()]);
                    return $existing->fresh();
                }

                return Booking::create([
                    'study_class_id' => $lockedClass->id,
                    'student_id' => $request->user()->id,
                    'status' => 'confirmed',
                    'booked_at' => now(),
                ]);
            });
        } catch (ValidationException $exception) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $exception->errors()['class'][0] ?? 'No se pudo reservar la clase.'], 422);
            }
            throw $exception;
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Tu cupo virtual está reservado.', 'booking_id' => $booking->id], 201);
        }

        return redirect()->route('dashboard')->with('status', 'Tu cupo virtual está reservado.');
    }

    public function destroy(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($request->user()->isStudent() && $booking->student_id === $request->user()->id, 403);
        $booking->update(['status' => 'cancelled']);

        return redirect()->route('dashboard', ['vista' => 'calendar'])->with('status', 'La reserva se canceló.');
    }
}
