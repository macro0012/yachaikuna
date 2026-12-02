<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Resource;
use App\Models\StudyClass;
use App\Models\StudyTask;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class YachaykunaFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_classes_but_must_sign_in_for_their_aula(): void
    {
        $this->get('/')->assertOk()->assertSee('Todas las clases son virtuales');
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_registration_hashes_password_and_keeps_the_selected_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Estudiante de Prueba',
            'email' => 'student-flow@example.test',
            'password' => 'secure-test-password',
            'password_confirmation' => 'secure-test-password',
            'role' => 'student',
        ]);

        $user = User::where('email', 'student-flow@example.test')->firstOrFail();
        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertSame('student', $user->role);
        $this->assertTrue(Hash::check('secure-test-password', $user->password));
    }

    public function test_admin_dashboard_is_restricted_to_admin_accounts(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $this->actingAs($student)->get(route('admin.dashboard'))->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Panel de control')
            ->assertSee('Usuarios por rol')
            ->assertSee('Estado de clases')
            ->assertSee('Estado de reservas')
            ->assertSee('Nuevas cuentas')
            ->assertSee('Perfiles docentes')
            ->assertSee('Recursos por asignatura')
            ->assertDontSee($admin->email);
    }

    public function test_teacher_publishes_an_online_class_and_student_can_book_a_seat(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher', 'is_verified' => true]);
        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($teacher)->post(route('classes.store'), [
            'title' => 'Álgebra virtual',
            'subject' => 'Matemática',
            'grade' => '3',
            'description' => 'Repaso de ecuaciones.',
            'starts_at' => now()->addDay()->format('Y-m-d\TH:i'),
            'duration_minutes' => 60,
            'meeting_url' => 'https://meet.google.com/abc-defg-hij',
            'capacity' => 2,
        ])->assertRedirect(route('dashboard', ['vista' => 'classes']));

        $studyClass = StudyClass::where('title', 'Álgebra virtual')->firstOrFail();
        $this->assertTrue($studyClass->is_published);
        $this->assertSame($teacher->id, $studyClass->teacher_id);

        $this->actingAs($student)->post(route('classes.book', $studyClass))
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('bookings', [
            'study_class_id' => $studyClass->id,
            'student_id' => $student->id,
            'status' => 'confirmed',
        ]);
        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_teacher_cannot_book_a_student_seat_and_class_link_is_not_public(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $class = StudyClass::create([
            'teacher_id' => $teacher->id,
            'title' => 'Clase privada de prueba',
            'subject' => 'Física',
            'grade' => '4',
            'starts_at' => now()->addDay(),
            'duration_minutes' => 60,
            'meeting_url' => 'https://meet.google.com/private-room',
            'capacity' => 5,
            'is_published' => true,
        ]);

        $this->get('/')->assertOk()->assertSee($class->title)->assertDontSee($class->meeting_url);
        $this->actingAs($teacher)->post(route('classes.book', $class))->assertForbidden();
        $this->assertSame(0, Booking::count());
    }

    public function test_teacher_can_share_a_pdf_and_an_https_link_together(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher', 'is_verified' => true]);
        Storage::fake('public');

        $this->actingAs($teacher)->post(route('resources.store'), [
            'title' => 'Guía con enlace complementario',
            'subject' => 'Matemática',
            'summary' => 'Material descargable y recurso externo.',
            'file' => UploadedFile::fake()->create('guia.pdf', 100, 'application/pdf'),
            'external_url' => 'https://example.com/guia',
        ])->assertRedirect(route('dashboard', ['vista' => 'resources']));

        $resource = Resource::where('title', 'Guía con enlace complementario')->firstOrFail();
        $this->assertSame('https://example.com/guia', $resource->external_url);
        Storage::disk('public')->assertExists($resource->file_path);
    }

    public function test_teacher_registration_requires_separately_typed_evidence(): void
    {
        $this->from('/')->post(route('register.store'), [
            'name' => 'Docente Pendiente',
            'email' => 'teacher-without-evidence@example.test',
            'password' => 'secure-test-password',
            'password_confirmation' => 'secure-test-password',
            'role' => 'teacher',
            'teacher_statement' => 'Tengo experiencia dando clases de reforzamiento.',
        ])->assertRedirect('/')->assertSessionHasErrors(['evidences']);
    }

    public function test_student_can_apply_multiple_task_changes_together(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $first = StudyTask::create(['user_id' => $student->id, 'title' => 'Leer el texto']);
        $second = StudyTask::create(['user_id' => $student->id, 'title' => 'Practicar ejercicios']);

        $this->actingAs($student)->putJson(route('tasks.sync'), [
            'tasks' => [
                ['id' => $first->id, 'completed' => true],
                ['id' => $second->id, 'completed' => false],
            ],
        ])->assertOk()->assertJsonPath('removed', 1);

        $this->assertDatabaseMissing('study_tasks', ['id' => $first->id]);
        $this->assertDatabaseHas('study_tasks', ['id' => $second->id, 'completed' => false]);
    }
}
