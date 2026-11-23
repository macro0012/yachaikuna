<?php

namespace App\Http\Controllers;

use App\Models\TeacherEvidenceFile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Throwable;

class TeacherApplicationController extends Controller
{
    public function resubmit(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isTeacher(), 403);
        $application = $request->user()->teacherApplication;
        abort_unless($application && $application->status === 'rejected', 403, 'Solo puedes volver a enviar una solicitud rechazada.');

        $validated = $request->validate([
            'teacher_statement' => ['required', 'string', 'min:20', 'max:1500'],
            'evidences' => ['required', 'array', 'min:1', 'max:5'],
            'evidences.*.type' => ['required', Rule::in(['dni_anverso', 'dni_reverso', 'titulo', 'constancia', 'experiencia', 'otro'])],
            'evidences.*.file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:1536'],
        ]);

        $storedPaths = [];
        try {
            DB::transaction(function () use ($request, $application, $validated, &$storedPaths) {
                $application->update([
                    'document_type' => $validated['evidences'][0]['type'],
                    'statement' => $validated['teacher_statement'],
                    'status' => 'pending',
                    'reviewed_by' => null,
                    'reviewed_at' => null,
                    'review_notes' => null,
                ]);

                foreach ($validated['evidences'] as $evidence) {
                    $file = $evidence['file'];
                    $path = $file->store('teacher-evidence', 'local');
                    if (! $path) {
                        throw new \RuntimeException('No se pudo guardar un archivo de evidencia.');
                    }
                    $storedPaths[] = $path;
                    $application->files()->create([
                        'evidence_type' => $evidence['type'],
                        'original_name' => mb_substr(basename($file->getClientOriginalName()), 0, 255),
                        'path' => $path,
                        'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
                        'size_bytes' => $file->getSize(),
                    ]);
                }
            });
        } catch (Throwable $exception) {
            foreach ($storedPaths as $path) {
                Storage::disk('local')->delete($path);
            }
            throw $exception;
        }

        return redirect()->route('dashboard')->with('status', 'Reenviamos tu evidencia para una nueva revisión.');
    }

    public function downloadEvidence(TeacherEvidenceFile $file)
    {
        abort_unless(Storage::disk('local')->exists($file->path), 404);

        return Storage::disk('local')->download($file->path, $file->original_name, [
            'Content-Type' => $file->mime_type,
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
