<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Throwable;

class AuthController extends Controller
{
    public function loginForm(): RedirectResponse
    {
        return redirect()->route('home', ['acceso' => 'login']);
    }

    public function registerForm(): RedirectResponse
    {
        return redirect()->route('home', ['acceso' => 'register']);
    }

    public function register(Request $request): RedirectResponse
    {
        $isTeacher = $request->input('role') === 'teacher';
        $rules = [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['student', 'teacher'])],
        ];

        if ($isTeacher) {
            $rules += [
                'teacher_statement' => ['required', 'string', 'min:20', 'max:1500'],
                'evidences' => ['required', 'array', 'min:1', 'max:5'],
                'evidences.*.type' => ['required', Rule::in(['dni_anverso', 'dni_reverso', 'titulo', 'constancia', 'experiencia', 'otro'])],
                'evidences.*.file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:1536'],
            ];
        }

        $validated = $request->validate($rules, [
            'name.required' => 'Escribe tu nombre completo.',
            'name.min' => 'El nombre debe tener al menos 2 caracteres.',
            'email.required' => 'Escribe tu correo electrónico.',
            'email.email' => 'Escribe un correo electrónico válido.',
            'email.unique' => 'Ya existe una cuenta con ese correo electrónico.',
            'password.required' => 'Crea una contraseña para tu cuenta.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'role.required' => 'Selecciona si participarás como estudiante o docente.',
            'role.in' => 'Selecciona un tipo de cuenta válido.',
            'teacher_statement.required' => 'Describe brevemente tu experiencia docente.',
            'teacher_statement.min' => 'Describe brevemente tu experiencia docente (al menos 20 caracteres).',
            'evidences.array' => 'Agrega cada evidencia por separado.',
            'evidences.required' => 'Adjunta al menos un documento como evidencia.',
            'evidences.min' => 'Adjunta al menos una evidencia docente.',
            'evidences.max' => 'Puedes adjuntar hasta cinco evidencias.',
            'evidences.*.type.required' => 'Selecciona qué documento corresponde a cada archivo.',
            'evidences.*.type.in' => 'Selecciona un tipo de evidencia válido.',
            'evidences.*.file.required' => 'Adjunta un archivo para cada evidencia.',
            'evidences.*.file.file' => 'El archivo seleccionado no es válido.',
            'evidences.*.file.mimes' => 'Adjunta archivos PDF, JPG o PNG.',
            'evidences.*.file.max' => 'Cada archivo debe pesar como máximo 1.5 MB.',
        ]);

        $storedPaths = [];
        try {
            $user = DB::transaction(function () use ($request, $validated, $isTeacher, &$storedPaths) {
                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => $validated['password'],
                    'role' => $validated['role'],
                ]);

                if ($isTeacher) {
                    $application = $user->teacherApplication()->create([
                        'document_type' => $validated['evidences'][0]['type'],
                        'statement' => $validated['teacher_statement'],
                        'status' => 'pending',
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
                }

                return $user;
            });
        } catch (Throwable $exception) {
            foreach ($storedPaths as $path) {
                Storage::disk('local')->delete($path);
            }
            throw $exception;
        }

        Auth::login($user);
        $request->session()->regenerate();

        $message = $isTeacher
            ? 'Tu cuenta docente está creada. El administrador revisará tus evidencias antes de habilitar publicaciones.'
            : 'Tu cuenta está lista. ¡Bienvenido a Yachaykuna!';

        return redirect()->route('dashboard')->with('status', $message);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Escribe tu correo electrónico.',
            'email.email' => 'Escribe un correo electrónico válido.',
            'password.required' => 'Escribe tu contraseña.',
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'El correo o la contraseña no son correctos.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended($request->user()->isAdmin() ? route('admin.dashboard') : route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'Has cerrado sesión.');
    }
}
