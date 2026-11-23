<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ResourceController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isTeacher(), 403, 'Solo docentes pueden compartir materiales.');
        if (! $request->user()->is_verified) {
            return back()->withErrors(['verification' => 'Un administrador debe verificar tu perfil antes de que compartas materiales.']);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:140'],
            'subject' => ['required', Rule::in(['Matemática', 'Comunicación', 'Inglés', 'Física', 'Química', 'Historia', 'Biología', 'Otro'])],
            'summary' => ['required', 'string', 'max:280'],
            'content' => ['nullable', 'string', 'max:12000'],
            'external_url' => ['nullable', Rule::url()->protocols(['https']), 'max:2048'],
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ], [
            'external_url.url' => 'Ingresa una URL válida que comience con https://.',
            'file.mimes' => 'El archivo debe estar en formato PDF.',
            'file.max' => 'El PDF debe pesar como máximo 10 MB.',
        ]);

        if (! $request->hasFile('file') && empty($validated['external_url']) && empty($validated['content'])) {
            return back()->withErrors(['file' => 'Agrega un PDF, una liga segura o el contenido del material.'])->withInput();
        }

        $path = $request->file('file')?->store('resources', 'public');
        $request->user()->resources()->create([
            ...$validated,
            'file_path' => $path,
            'file_type' => $path ? 'PDF' : 'Enlace',
            'is_published' => true,
        ]);

        return redirect()->route('dashboard', ['vista' => 'resources'])->with('status', 'El material se compartió con la comunidad.');
    }

    public function download(Request $request, Resource $resource)
    {
        abort_unless($resource->is_published, 404);
        abort_unless($resource->file_path, 404, 'Este recurso no tiene un archivo adjunto.');

        return Storage::disk('public')->download($resource->file_path);
    }
}
