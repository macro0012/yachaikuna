<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <meta name="theme-color" content="#f5f5f7" />
  <title>Administración — Yachaykuna Cusco</title>
  <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml" />
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v={{ filemtime(public_path('css/styles.css')) }}" />
  <link rel="stylesheet" href="{{ asset('css/aula.css') }}?v={{ filemtime(public_path('css/aula.css')) }}" />
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}" />
</head>
<body class="aula-body admin-body">
  <a class="skip-link" href="#adminMain">Saltar al contenido</a>
  <header class="aula-header admin-header">
    <a class="aula-brand" href="{{ route('admin.dashboard') }}" aria-label="Administración Yachaykuna">
      <svg class="aula-brand__mark" viewBox="0 0 32 32" aria-hidden="true"><defs><linearGradient id="adminBrandGrad" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#0a7a68"/><stop offset="1" stop-color="#c97a35"/></linearGradient></defs><rect width="32" height="32" rx="9" fill="url(#adminBrandGrad)"/><path d="M16 5.5 18.6 13.4 26.5 16l-7.9 2.6L16 26.5l-2.6-7.9L5.5 16l7.9-2.6L16 5.5Z" fill="#fff"/></svg>
      <span>Yachaykuna</span><small>ADMIN</small>
    </a>
    <div class="aula-header__right"><a class="aula-header__home" href="{{ route('home') }}">Ver sitio</a><span class="aula-header__divider"></span><span class="aula-header__avatar admin-avatar">{{ $admin->initials }}</span><span class="aula-header__name">{{ $admin->name }}</span><form method="POST" action="{{ route('logout') }}">@csrf<button class="aula-logout" type="submit"><svg class="icon"><use href="#admin-logout"/></svg><span>Salir</span></button></form></div>
  </header>

  <svg class="admin-svg" aria-hidden="true"><defs>
    <symbol id="admin-home" viewBox="0 0 24 24"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V10Z"/></symbol>
    <symbol id="admin-users" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></symbol>
    <symbol id="admin-calendar" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 10h18"/></symbol>
    <symbol id="admin-book" viewBox="0 0 24 24"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21.5V5.5Z"/><path d="M4 18.5A2.5 2.5 0 0 1 6.5 16H20"/></symbol>
    <symbol id="admin-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m3 7 9 6 9-6"/></symbol>
    <symbol id="admin-check" viewBox="0 0 24 24"><path d="m5 13 4 4L19 7"/></symbol>
    <symbol id="admin-logout" viewBox="0 0 24 24"><path d="M10 17l5-5-5-5M15 12H3"/><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></symbol>
  </defs></svg>

  <div class="admin-shell">
    <aside class="admin-sidebar">
      <div class="admin-sidebar__identity"><span class="admin-shield">A</span><div><strong>Panel de control</strong><small>Acceso exclusivo</small></div></div>
      <p class="sidebar-label">GESTIÓN</p>
      <nav class="admin-nav" aria-label="Secciones de administración">
        <a href="#resumen"><svg class="icon"><use href="#admin-home"/></svg>Resumen</a>
        <a href="#usuarios"><svg class="icon"><use href="#admin-users"/></svg>Usuarios <span>{{ $userCount }}</span></a>
        <a href="#solicitudes"><svg class="icon"><use href="#admin-check"/></svg>Solicitudes <span>{{ $pendingApplications }}</span></a>
        <a href="#clases"><svg class="icon"><use href="#admin-calendar"/></svg>Clases <span>{{ $pendingClasses }}</span></a>
        <a href="#recursos"><svg class="icon"><use href="#admin-book"/></svg>Recursos</a>
        <a href="#boletin"><svg class="icon"><use href="#admin-mail"/></svg>Boletín</a>
        <a href="#seguridad"><svg class="icon"><use href="#admin-check"/></svg>Seguridad</a>
      </nav>
      <div class="admin-sidebar__note"><svg class="icon"><use href="#admin-check"/></svg><p>Este panel solo está disponible para cuentas con rol de administrador.</p></div>
    </aside>

    <main class="admin-main" id="adminMain">
      @if(session('status'))<div class="server-flash" role="status">{{ session('status') }}</div>@endif
      @if($errors->any())<div class="server-flash server-flash--error" role="alert">{{ $errors->first() }}</div>@endif

      <section class="admin-section" id="resumen">
        <div class="admin-welcome"><div><p class="eyebrow">CENTRO DE ADMINISTRACIÓN</p><h1>Hola, {{ Str::before($admin->name, ' ') }}.</h1><p>Supervisa la comunidad, las publicaciones y los materiales de Yachaykuna.</p></div><span class="admin-date">{{ now()->locale('es')->translatedFormat('l, d \d\e F Y') }}</span></div>
        <div class="admin-stats">
          <article><span class="admin-stat-icon admin-stat-icon--green"><svg class="icon"><use href="#admin-users"/></svg></span><div><strong>{{ number_format($userCount) }}</strong><span>usuarios de comunidad</span><small>{{ $teacherCount }} docentes</small></div></article>
          <article><span class="admin-stat-icon admin-stat-icon--amber"><svg class="icon"><use href="#admin-calendar"/></svg></span><div><strong>{{ number_format($classCount) }}</strong><span>clases publicadas</span><small>{{ $pendingClasses }} retiradas</small></div></article>
          <article><span class="admin-stat-icon admin-stat-icon--blue"><svg class="icon"><use href="#admin-check"/></svg></span><div><strong>{{ number_format($bookingCount) }}</strong><span>reservas confirmadas</span><small>en la plataforma</small></div></article>
          <article><span class="admin-stat-icon admin-stat-icon--purple"><svg class="icon"><use href="#admin-book"/></svg></span><div><strong>{{ number_format($resourceCount) }}</strong><span>recursos disponibles</span><small>{{ $unverifiedTeachers }} docentes por verificar</small></div></article>
        </div>
        @php
          $roleTotal = max($userCount, 1);
          $studentShare = round($studentCount / $roleTotal * 100, 1);
          $teacherShare = round($teacherCount / $roleTotal * 100, 1);
          $classTotal = max($classCount + $pendingClasses, 1);
          $bookingTotal = max($bookingCount + $cancelledBookingCount, 1);
          $teacherTotal = max($teacherCount, 1);
        @endphp
        <div class="admin-charts" aria-label="Gráficos de actividad">
          <article class="admin-chart-card">
            <div class="admin-chart-card__heading">
              <div><p class="panel-kicker">COMUNIDAD</p><h2>Usuarios por rol</h2><p>Estudiantes y docentes; las cuentas admin se excluyen.</p></div>
            </div>
            <div class="admin-donut-layout">
              <div class="admin-donut {{ $userCount === 0 ? 'is-empty' : '' }}" style="--students: {{ $studentShare }}%;" role="img" aria-label="{{ $studentCount }} estudiantes y {{ $teacherCount }} docentes; no incluye cuentas administrativas">
                <div class="admin-donut__center"><strong>{{ number_format($userCount) }}</strong><span>cuentas</span></div>
              </div>
              <ul class="admin-chart-legend">
                <li><span class="admin-chart-dot admin-chart-dot--students"></span><span>Estudiantes</span><strong>{{ number_format($studentCount) }}</strong></li>
                <li><span class="admin-chart-dot admin-chart-dot--teachers"></span><span>Docentes</span><strong>{{ number_format($teacherCount) }}</strong></li>
              </ul>
            </div>
          </article>

          <article class="admin-chart-card">
            <div class="admin-chart-card__heading">
              <div><p class="panel-kicker">CRECIMIENTO</p><h2>Nuevas cuentas</h2><p>Estudiantes y docentes · últimos seis meses.</p></div>
            </div>
            <div class="admin-monthly-chart" role="img" aria-label="Nuevas cuentas de estudiantes y docentes por mes durante los últimos seis meses">
              @foreach($monthlyRegistrations as $month)
                @php $barHeight = $month['count'] ? max(5, round($month['count'] / $maxMonthlyRegistrations * 100)) : 0; @endphp
                <div class="admin-monthly-column" aria-label="{{ $month['label'] }}: {{ $month['count'] }} cuentas">
                  <div class="admin-monthly-column__plot"><span class="admin-monthly-column__value">{{ $month['count'] }}</span><span class="admin-monthly-column__bar" style="height: {{ $barHeight }}%"></span></div>
                  <span class="admin-monthly-column__label">{{ $month['label'] }}</span>
                </div>
              @endforeach
            </div>
          </article>

          <article class="admin-chart-card">
            <div class="admin-chart-card__heading">
              <div><p class="panel-kicker">VERIFICACIÓN</p><h2>Perfiles docentes</h2><p>Estado de revisión de cuentas docentes.</p></div>
            </div>
            <div class="admin-chart-rows">
              <div class="admin-chart-row">
                <div class="admin-chart-row__label"><span>Verificados</span><strong>{{ number_format($verifiedTeacherCount) }}</strong></div>
                <div class="admin-chart-track"><span class="admin-chart-track__published" style="width: {{ round($verifiedTeacherCount / $teacherTotal * 100, 1) }}%"></span></div>
              </div>
              <div class="admin-chart-row">
                <div class="admin-chart-row__label"><span>Pendientes</span><strong>{{ number_format($unverifiedTeachers) }}</strong></div>
                <div class="admin-chart-track"><span class="admin-chart-track__retired" style="width: {{ round($unverifiedTeachers / $teacherTotal * 100, 1) }}%"></span></div>
              </div>
            </div>
            <p class="admin-chart-footnote">Total: {{ number_format($teacherCount) }} docentes</p>
          </article>

          <article class="admin-chart-card">
            <div class="admin-chart-card__heading">
              <div><p class="panel-kicker">PUBLICACIONES</p><h2>Estado de clases</h2><p>Clases visibles y retiradas.</p></div>
            </div>
            <div class="admin-chart-rows">
              <div class="admin-chart-row">
                <div class="admin-chart-row__label"><span>Publicadas</span><strong>{{ number_format($classCount) }}</strong></div>
                <div class="admin-chart-track"><span class="admin-chart-track__published" style="width: {{ round($classCount / $classTotal * 100, 1) }}%"></span></div>
              </div>
              <div class="admin-chart-row">
                <div class="admin-chart-row__label"><span>Retiradas</span><strong>{{ number_format($pendingClasses) }}</strong></div>
                <div class="admin-chart-track"><span class="admin-chart-track__retired" style="width: {{ round($pendingClasses / $classTotal * 100, 1) }}%"></span></div>
              </div>
            </div>
            <p class="admin-chart-footnote">Total: {{ number_format($classCount + $pendingClasses) }} clases</p>
          </article>

          <article class="admin-chart-card">
            <div class="admin-chart-card__heading">
              <div><p class="panel-kicker">RESERVAS</p><h2>Estado de reservas</h2><p>Confirmadas y canceladas.</p></div>
            </div>
            <div class="admin-chart-rows">
              <div class="admin-chart-row">
                <div class="admin-chart-row__label"><span>Confirmadas</span><strong>{{ number_format($bookingCount) }}</strong></div>
                <div class="admin-chart-track"><span class="admin-chart-track__confirmed" style="width: {{ round($bookingCount / $bookingTotal * 100, 1) }}%"></span></div>
              </div>
              <div class="admin-chart-row">
                <div class="admin-chart-row__label"><span>Canceladas</span><strong>{{ number_format($cancelledBookingCount) }}</strong></div>
                <div class="admin-chart-track"><span class="admin-chart-track__cancelled" style="width: {{ round($cancelledBookingCount / $bookingTotal * 100, 1) }}%"></span></div>
              </div>
            </div>
            <p class="admin-chart-footnote">Total: {{ number_format($bookingCount + $cancelledBookingCount) }} reservas</p>
          </article>

          <article class="admin-chart-card">
            <div class="admin-chart-card__heading">
              <div><p class="panel-kicker">BIBLIOTECA</p><h2>Recursos por asignatura</h2><p>Principales categorías registradas.</p></div>
            </div>
            @if($resourceSubjects->isNotEmpty())
              <div class="admin-chart-rows admin-chart-rows--subjects">
                @foreach($resourceSubjects as $subject)
                  <div class="admin-chart-row">
                    <div class="admin-chart-row__label"><span>{{ $subject['subject'] }}</span><strong>{{ number_format($subject['count']) }}</strong></div>
                    <div class="admin-chart-track"><span class="admin-chart-track__published" style="width: {{ round($subject['count'] / $maxResourceSubjectCount * 100, 1) }}%"></span></div>
                  </div>
                @endforeach
              </div>
            @else
              <p class="admin-chart-empty">Aún no hay recursos para graficar.</p>
            @endif
          </article>
        </div>
      </section>

      <section class="admin-section" id="usuarios">
        <div class="admin-section-heading"><div><p class="panel-kicker">CUENTAS Y ROLES</p><h2>Usuarios</h2><p>Administra roles y revisa perfiles docentes.</p></div><label class="admin-search"><span class="sr-only">Buscar usuarios</span><input type="search" placeholder="Buscar nombre o correo" data-admin-search="users"></label></div>
        <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Usuario</th><th>Rol</th><th>Estado docente</th><th>Registro</th><th>Acciones</th></tr></thead><tbody>
          @forelse($users as $account)
            <tr data-admin-row="users" data-search="{{ $account->name }} {{ $account->email }} {{ $account->role }}"><td><div class="admin-user"><span class="admin-user__avatar">{{ $account->initials }}</span><span><strong>{{ $account->name }}</strong><small>{{ $account->email }}</small></span></div></td><td><span class="role-tag role-tag--{{ $account->role }}">{{ ['admin'=>'Admin','teacher'=>'Docente','student'=>'Estudiante'][$account->role] ?? $account->role }}</span></td><td>@if($account->isTeacher())<span class="verify-state {{ $account->is_verified ? 'is-verified' : 'is-pending' }}">{{ $account->is_verified ? 'Verificado' : 'Pendiente' }}</span>@else<span class="muted-cell">—</span>@endif</td><td>{{ $account->created_at->format('d/m/Y') }}</td><td><div class="admin-actions">
              @if($account->isTeacher())@if($account->teacherApplication)<a class="admin-action-button" href="#solicitudes">Ver solicitud</a>@else<form method="POST" action="{{ route('admin.users.verify',$account) }}">@csrf @method('PATCH')<button class="admin-action-button" type="submit">{{ $account->is_verified ? 'Retirar verificación' : 'Verificar docente' }}</button></form>@endif @endif
              @if(!$account->is($admin))<form method="POST" action="{{ route('admin.users.role',$account) }}" class="admin-role-form">@csrf @method('PATCH')<select name="role" aria-label="Cambiar rol de {{ $account->name }}">@foreach(['student'=>'Estudiante','teacher'=>'Docente','admin'=>'Admin'] as $value=>$label)<option value="{{ $value }}" @selected($account->role===$value)>{{ $label }}</option>@endforeach</select><button class="admin-action-button" type="submit">Aplicar</button></form><form method="POST" action="{{ route('admin.users.destroy',$account) }}" data-confirm="¿Eliminar la cuenta y sus datos asociados?">@csrf @method('DELETE')<button class="admin-action-button admin-action-button--danger" type="submit">Eliminar</button></form>@endif
            </div></td></tr>
          @empty<tr><td colspan="5" class="admin-empty">Todavía no hay usuarios registrados.</td></tr>@endforelse
        </tbody></table></div><div class="admin-pagination">{{ $users->links() }}</div>
      </section>

      <section class="admin-section" id="solicitudes">
        <div class="admin-section-heading"><div><p class="panel-kicker">REVISIÓN DE EVIDENCIAS</p><h2>Solicitudes docentes</h2><p>Los archivos adjuntos son privados y solo se entregan desde esta sesión administradora.</p></div></div>
        <div class="teacher-applications">
          @forelse($applications as $application)
            <article class="teacher-application-card">
              <div class="teacher-application-card__head"><div><span class="verify-state {{ $application->status === 'approved' ? 'is-verified' : ($application->status === 'rejected' ? 'is-pending' : '') }}">{{ ['pending'=>'Pendiente','approved'=>'Aprobada','rejected'=>'Requiere cambios'][$application->status] ?? $application->status }}</span><h3>{{ $application->user->name }}</h3><p>{{ $application->user->email }} · Enviada {{ $application->created_at->format('d/m/Y H:i') }}</p></div><div class="teacher-application-card__type">{{ ['dni_anverso'=>'DNI · anverso','dni_reverso'=>'DNI · reverso','titulo'=>'Título o grado','constancia'=>'Constancia','experiencia'=>'Experiencia','otro'=>'Otro'][$application->document_type] ?? $application->document_type }}</div></div>
              <p class="teacher-application-card__statement">{{ $application->statement }}</p>
              <div class="evidence-file-list"><strong>Evidencias adjuntas ({{ $application->files->count() }})</strong><div>@forelse($application->files as $file)<a href="{{ route('admin.teacher-evidence.download',$file) }}"><svg class="icon"><use href="#admin-book"/></svg><span>{{ ['dni_anverso'=>'DNI · anverso','dni_reverso'=>'DNI · reverso','titulo'=>'Título o grado','constancia'=>'Constancia','experiencia'=>'Experiencia','otro'=>'Otro'][$file->evidence_type] ?? $file->evidence_type }} · {{ $file->original_name }}</span><small>{{ number_format($file->size_bytes / 1024, 0) }} KB</small></a>@empty<p>No hay archivos adjuntos.</p>@endforelse</div></div>
              @if(in_array($application->status, ['pending','approved'], true))
                <form class="application-review-form" method="POST" action="{{ route('admin.teacher-applications.review',$application) }}">@csrf @method('PATCH')<label class="field"><span>Nota de revisión (obligatoria si rechazas o revocas)</span><textarea name="review_notes" rows="2" maxlength="2000" placeholder="Describe los cambios o documentos que hacen falta.">{{ old('review_notes', $application->review_notes) }}</textarea></label><div class="application-review-form__actions">@if($application->status==='pending')<button class="admin-action-button" type="submit" name="status" value="approved">Aprobar docente</button>@endif<button class="admin-action-button admin-action-button--danger" type="submit" name="status" value="rejected">{{ $application->status==='approved' ? 'Revocar aprobación' : 'Rechazar y solicitar cambios' }}</button></div></form>
              @elseif($application->review_notes)
                <p class="application-review-note"><strong>Nota de revisión:</strong> {{ $application->review_notes }}</p>
              @endif
              @if($application->reviewer)<p class="application-review-by">Revisada por {{ $application->reviewer->name }} · {{ $application->reviewed_at?->format('d/m/Y H:i') }}</p>@endif
            </article>
          @empty
            <div class="admin-empty-card">No hay solicitudes docentes todavía.</div>
          @endforelse
        </div>
        <div class="admin-pagination">{{ $applications->links() }}</div>
      </section>

      <section class="admin-section" id="clases">
        <div class="admin-section-heading"><div><p class="panel-kicker">PUBLICACIONES VIRTUALES</p><h2>Clases</h2><p>Revisa horarios, docentes y reservas. Las clases retiradas no aparecen en la búsqueda.</p></div><label class="admin-search"><span class="sr-only">Buscar clases</span><input type="search" placeholder="Buscar clase, curso o docente" data-admin-search="classes"></label></div>
        <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Clase</th><th>Docente</th><th>Horario</th><th>Cupos</th><th>Estado</th><th>Acción</th></tr></thead><tbody>
          @forelse($classes as $class)
            <tr data-admin-row="classes" data-search="{{ $class->title }} {{ $class->subject }} {{ $class->teacher->name }}"><td><strong>{{ $class->title }}</strong><small class="table-subtitle">{{ $class->subject }} · {{ ctype_digit((string)$class->grade) ? $class->grade.'.º secundaria' : $class->grade }}</small></td><td>{{ $class->teacher->name }}@if($class->teacher->is_verified)<small class="verified-caption">Perfil verificado</small>@endif</td><td>{{ $class->starts_at->format('d/m/Y H:i') }}<small class="table-subtitle">Online · {{ $class->duration_minutes }} min</small></td><td>{{ $class->confirmed_bookings_count }} / {{ $class->capacity }}</td><td><span class="verify-state {{ $class->is_published ? 'is-verified' : 'is-pending' }}">{{ $class->is_published ? 'Publicada' : 'Retirada' }}</span></td><td><form method="POST" action="{{ route('admin.classes.status',$class) }}">@csrf @method('PATCH')<input type="hidden" name="is_published" value="{{ $class->is_published ? 0 : 1 }}" /><button class="admin-action-button" type="submit">{{ $class->is_published ? 'Retirar' : 'Publicar' }}</button></form></td></tr>
          @empty<tr><td colspan="6" class="admin-empty">Todavía no se han publicado clases.</td></tr>@endforelse
        </tbody></table></div><div class="admin-pagination">{{ $classes->links() }}</div>
      </section>

      <section class="admin-section" id="recursos">
        <div class="admin-section-heading"><div><p class="panel-kicker">BIBLIOTECA</p><h2>Recursos</h2><p>Administra los materiales compartidos por docentes.</p></div><label class="admin-search"><span class="sr-only">Buscar recursos</span><input type="search" placeholder="Buscar material o curso" data-admin-search="resources"></label></div>
        <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Material</th><th>Curso</th><th>Autor</th><th>Formato</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>
          @forelse($resources as $resource)
            <tr data-admin-row="resources" data-search="{{ $resource->title }} {{ $resource->subject }} {{ $resource->owner?->name }}"><td><strong>{{ $resource->title }}</strong><small class="table-subtitle">{{ $resource->summary }}</small></td><td>{{ $resource->subject }}</td><td>{{ $resource->owner?->name ?: 'Biblioteca' }}</td><td>{{ $resource->file_type }}</td><td><span class="verify-state {{ $resource->is_published ? 'is-verified' : 'is-pending' }}">{{ $resource->is_published ? 'Visible' : 'Oculto' }}</span></td><td><div class="admin-actions"><form method="POST" action="{{ route('admin.resources.status',$resource) }}">@csrf @method('PATCH')<input type="hidden" name="is_published" value="{{ $resource->is_published ? 0 : 1 }}" /><button class="admin-action-button" type="submit">{{ $resource->is_published ? 'Ocultar' : 'Mostrar' }}</button></form><form method="POST" action="{{ route('admin.resources.destroy',$resource) }}" data-confirm="¿Eliminar este recurso definitivamente?">@csrf @method('DELETE')<button class="admin-action-button admin-action-button--danger" type="submit">Eliminar</button></form></div></td></tr>
          @empty<tr><td colspan="6" class="admin-empty">No hay recursos registrados.</td></tr>@endforelse
        </tbody></table></div><div class="admin-pagination">{{ $resources->links() }}</div>
      </section>

      <section class="admin-section" id="boletin">
        <div class="admin-section-heading"><div><p class="panel-kicker">COMUNICACIÓN</p><h2>Suscripciones al boletín</h2><p>{{ $subscriptions->total() }} correos registrados.</p></div></div>
        <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Correo electrónico</th><th>Fecha de suscripción</th><th></th></tr></thead><tbody>@forelse($subscriptions as $subscription)<tr><td>{{ $subscription->email }}</td><td>{{ $subscription->created_at->format('d/m/Y H:i') }}</td><td><form method="POST" action="{{ route('admin.newsletters.destroy',$subscription) }}" data-confirm="¿Eliminar esta suscripción?">@csrf @method('DELETE')<button class="admin-action-button admin-action-button--danger" type="submit">Eliminar</button></form></td></tr>@empty<tr><td colspan="3" class="admin-empty">Aún no hay suscripciones.</td></tr>@endforelse</tbody></table></div><div class="admin-pagination">{{ $subscriptions->links() }}</div>
      </section>
      <section class="admin-section" id="seguridad">
        <div class="admin-section-heading"><div><p class="panel-kicker">PROTEGE TU ACCESO</p><h2>Cambiar contraseña</h2><p>Actualiza la contraseña temporal de administrador por una personal y segura.</p></div></div>
        <form class="admin-security-form" method="POST" action="{{ route('account.password') }}">@csrf @method('PUT')
          <label class="field"><span>Contraseña actual</span><input type="password" name="current_password" autocomplete="current-password" required /></label>
          <div class="form-grid"><label class="field"><span>Nueva contraseña (mín. 12 caracteres)</span><input type="password" name="password" autocomplete="new-password" minlength="12" required /></label><label class="field"><span>Repite la nueva contraseña</span><input type="password" name="password_confirmation" autocomplete="new-password" minlength="12" required /></label></div>
          @foreach(['current_password','password'] as $field)@error($field)<p class="form-error">{{ $message }}</p>@enderror @endforeach
          <button class="admin-action-button" type="submit">Actualizar contraseña</button>
        </form>
      </section>
      <footer class="admin-footer">Yachaykuna Cusco · Panel de administración · Acceso restringido</footer>
    </main>
  </div>
  <script src="{{ asset('js/flash.js') }}?v={{ filemtime(public_path('js/flash.js')) }}" defer></script>
  <script src="{{ asset('js/admin.js') }}?v={{ filemtime(public_path('js/admin.js')) }}" defer></script>
</body>
</html>
