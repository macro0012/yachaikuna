<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <meta name="theme-color" content="#f5f5f7" />
  <title>Mi aula — Yachaykuna Cusco</title>
  <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml" />
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v={{ filemtime(public_path('css/styles.css')) }}" />
  <link rel="stylesheet" href="{{ asset('css/aula.css') }}?v={{ filemtime(public_path('css/aula.css')) }}" />
  <script>document.documentElement.classList.add('js');</script>
</head>
<body class="aula-body" data-role="{{ $user->role }}" data-initial-view="{{ in_array($activeView, ['overview','calendar','classes','resources','tools'], true) ? $activeView : 'overview' }}">
  <a class="skip-link" href="#aulaMain">Saltar al contenido</a>
  <svg class="svg-sprite" aria-hidden="true" focusable="false"><defs>
    <symbol id="a-home" viewBox="0 0 24 24"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V10Z"/></symbol>
    <symbol id="a-calendar" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 10h18"/></symbol>
    <symbol id="a-book" viewBox="0 0 24 24"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21.5V5.5Z"/><path d="M4 18.5A2.5 2.5 0 0 1 6.5 16H20"/></symbol>
    <symbol id="a-tools" viewBox="0 0 24 24"><path d="m14.7 6.3 3 3M4 20l8.8-8.8M14.5 4.5a4 4 0 0 0 5 5L11 18l-3-3 8-8.5a4 4 0 0 0-1.5-2Z"/><path d="m4 4 4 4M5 3l4 4"/></symbol>
    <symbol id="a-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></symbol>
    <symbol id="a-video" viewBox="0 0 24 24"><rect x="3" y="6" width="13" height="12" rx="3"/><path d="m16 10 5-3v10l-5-3"/></symbol>
    <symbol id="a-check" viewBox="0 0 24 24"><path d="m5 13 4 4L19 7"/></symbol>
    <symbol id="a-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></symbol>
    <symbol id="a-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
    <symbol id="a-spark" viewBox="0 0 24 24"><path d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3Z"/></symbol>
    <symbol id="a-file" viewBox="0 0 24 24"><path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9l-6-6Z"/><path d="M14 3v6h6M8 13h8M8 17h8"/></symbol>
    <symbol id="a-users" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></symbol>
    <symbol id="a-logout" viewBox="0 0 24 24"><path d="M10 17l5-5-5-5M15 12H3"/><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></symbol>
    <symbol id="a-download" viewBox="0 0 24 24"><path d="M12 3v12m-5-5 5 5 5-5M4 17v3h16v-3"/></symbol>
  </defs></svg>

  @php
    $initials = collect(preg_split('/\s+/', trim($user->name)) ?: [])->filter()->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('');
  @endphp

  <header class="aula-header">
    <a class="aula-brand" href="{{ route('home') }}" aria-label="Yachaykuna Cusco, inicio">
      <svg class="aula-brand__mark" viewBox="0 0 32 32" aria-hidden="true"><defs><linearGradient id="aulaBrandGrad" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#0a7a68"/><stop offset="1" stop-color="#c97a35"/></linearGradient></defs><rect width="32" height="32" rx="9" fill="url(#aulaBrandGrad)"/><path d="M16 5.5 18.6 13.4 26.5 16l-7.9 2.6L16 26.5l-2.6-7.9L5.5 16l7.9-2.6L16 5.5Z" fill="#fff"/><circle cx="16" cy="16" r="1.7" fill="#0a5f52"/></svg>
      <span>Yachaykuna</span><small>AULA</small>
    </a>
    <div class="aula-header__right">
      <a class="aula-header__home" href="{{ route('home') }}">Volver al inicio</a><span class="aula-header__divider" aria-hidden="true"></span>
      <span class="aula-header__avatar" data-user-initials>{{ $initials }}</span><span class="aula-header__name">{{ $user->name }}</span>
      <form method="POST" action="{{ route('logout') }}">@csrf
        <button class="aula-logout" type="submit" aria-label="Cerrar sesión"><svg class="icon"><use href="#a-logout"/></svg><span>Salir</span></button>
      </form>
    </div>
  </header>

  <div class="aula-shell">
    <div class="aula-workspace">
      <aside class="aula-sidebar" aria-label="Navegación del aula">
        <div class="sidebar-profile"><span class="sidebar-profile__avatar {{ $user->isTeacher() ? 'sidebar-profile__avatar--teacher' : '' }}" data-user-initials>{{ $initials }}</span><div><strong>{{ $user->name }}</strong><span>{{ $user->isTeacher() ? 'Mi espacio docente' : 'Mi espacio de aprendizaje' }}</span></div></div>
        <p class="sidebar-label">{{ $user->isTeacher() ? 'MI ESPACIO' : 'MI AULA' }}</p>
        <nav class="sidebar-nav" aria-label="Menú del aula">
          <button class="sidebar-link" type="button" data-view="overview"><svg class="icon"><use href="#a-home"/></svg>Resumen</button>
          <button class="sidebar-link" type="button" data-view="calendar"><svg class="icon"><use href="#a-calendar"/></svg>Calendario</button>
          <button class="sidebar-link" type="button" data-view="classes"><svg class="icon"><use href="#a-users"/></svg>{{ $user->isTeacher() ? 'Mis clases' : 'Explorar clases' }}</button>
          <button class="sidebar-link" type="button" data-view="resources"><svg class="icon"><use href="#a-book"/></svg>Recursos</button>
          <button class="sidebar-link" type="button" data-view="tools"><svg class="icon"><use href="#a-tools"/></svg>Herramientas</button>
        </nav>
        <div class="sidebar-callout {{ $user->isTeacher() ? 'sidebar-callout--teacher' : '' }}"><span class="callout-icon"><svg class="icon"><use href="#a-spark"/></svg></span><strong>{{ $user->isTeacher() ? 'Enseñar transforma.' : 'Un paso a la vez.' }}</strong><p>{{ $user->isTeacher() ? 'Cada sesión abre una oportunidad para aprender.' : 'Tu constancia construye grandes aprendizajes.' }}</p><button type="button" data-view-link="tools">Ver herramientas <svg class="icon"><use href="#a-arrow"/></svg></button></div>
        <a class="sidebar-back" href="{{ route('home') }}">← Explorar clases</a>
      </aside>

      <main class="aula-main" id="aulaMain">
        @if (session('status'))<div class="server-flash" role="status">{{ session('status') }}</div>@endif
        @if ($errors->any())<div class="server-flash server-flash--error" role="alert">{{ $errors->first() }}</div>@endif

        <section class="aula-view" data-view-panel="overview">
          <div class="aula-welcome"><div><p class="eyebrow">MI ESPACIO · {{ $user->isTeacher() ? 'DOCENTE' : 'ESTUDIANTE' }}</p><h1>¡Hola, {{ Str::before($user->name, ' ') }}! <span aria-hidden="true">✦</span></h1><p>{{ $user->isTeacher() ? 'Administra tus clases y acompaña el progreso de tus estudiantes.' : 'Organiza tus clases virtuales y sigue aprendiendo.' }}</p></div><button class="btn btn--brand" type="button" data-view-link="calendar"><svg class="icon"><use href="#a-calendar"/></svg>Ver calendario</button></div>
          @if($user->isTeacher() && ! $user->is_verified)
            <div class="admin-pending-notice" role="status"><strong>{{ $teacherApplication?->status === 'rejected' ? 'Tu solicitud necesita ajustes.' : 'Tu perfil docente está en revisión.' }}</strong><p>{{ $teacherApplication?->review_notes ?: 'Un administrador revisará las evidencias antes de habilitar tus publicaciones y materiales.' }}</p><button type="button" class="text-action" data-view-link="classes">Ver estado de solicitud</button></div>
          @endif
          <div class="dashboard-stats">
            <article class="dash-stat"><span class="dash-stat__icon dash-stat__icon--green"><svg class="icon"><use href="#a-calendar"/></svg></span><div><strong>{{ $upcomingCount }}</strong><span>{{ $user->isTeacher() ? 'sesiones próximas' : 'próximas actividades' }}</span></div></article>
            <article class="dash-stat"><span class="dash-stat__icon dash-stat__icon--amber"><svg class="icon"><use href="#a-check"/></svg></span><div><strong data-task-pending-stat>{{ $tasks->where('completed', false)->count() }}</strong><span>pendientes por hacer</span></div></article>
            <article class="dash-stat"><span class="dash-stat__icon dash-stat__icon--blue"><svg class="icon"><use href="#a-book"/></svg></span><div><strong>{{ $resources->count() }}</strong><span>recursos disponibles</span></div></article>
          </div>

          <div class="dashboard-grid dashboard-grid--student">
            <section class="dash-panel"><div class="panel-heading"><div><p class="panel-kicker">TU AGENDA</p><h2>{{ $user->isTeacher() ? 'Próximas sesiones' : 'Tu agenda' }}</h2></div><button class="text-action" type="button" data-view-link="calendar">Ver calendario <svg class="icon"><use href="#a-arrow"/></svg></button></div>
              <div class="upcoming-list">
                @forelse ($upcoming as $appointment)
                  <article class="upcoming-item"><span class="upcoming-date"><small>{{ $appointment['starts_at']->locale('es')->translatedFormat('D') }}</small><strong>{{ $appointment['starts_at']->format('d') }}</strong></span><div class="upcoming-copy"><strong>{{ $appointment['title'] }}</strong><span>{{ $appointment['subject'] ?: 'Estudio personal' }} · {{ $appointment['starts_at']->format('d/m H:i') }}</span></div><span class="upcoming-mode {{ $appointment['kind']==='study' ? 'upcoming-mode--study' : '' }}">{{ $appointment['kind']==='study' ? 'Estudio' : 'Online' }}</span></article>
                @empty
                  <div class="panel-empty"><span class="empty-round"><svg class="icon"><use href="#a-calendar"/></svg></span><p>{{ $user->isTeacher() ? 'Todavía no tienes sesiones. Publica tu primera clase virtual.' : 'Aún no tienes reservas. Explora las clases disponibles.' }}</p></div>
                @endforelse
              </div>
            </section>
            <section class="dash-panel dash-panel--tasks"><div class="panel-heading"><div><p class="panel-kicker">PEQUEÑOS AVANCES</p><h2>Mis pendientes</h2></div><button class="text-action" type="button" data-view-link="tools">Ver tareas</button></div>
              <div class="task-list" data-task-group><p class="task-group-empty" data-task-empty hidden>¡Todo listo! No tienes pendientes por ahora.</p>@foreach ($tasks->take(4) as $task)<form class="task-item-form" method="POST" action="{{ route('tasks.update', $task) }}" data-task-form data-task-id="{{ $task->id }}">@csrf @method('PATCH')<input type="hidden" name="completed" value="{{ $task->completed ? 1 : 0 }}" data-task-value /><label class="task-item"><input type="checkbox" data-task-complete {{ $task->completed ? 'checked' : '' }} aria-label="Marcar como {{ $task->completed ? 'pendiente' : 'completada' }}: {{ $task->title }}" /><span class="task-check"><svg class="icon"><use href="#a-check"/></svg></span><span><strong>{{ $task->title }}</strong><small>{{ $task->subject ?: 'Aprendizaje' }}</small></span></label><button class="task-save-fallback" type="submit">Guardar</button></form>@endforeach</div>
              <p class="task-progress"><span data-task-progress-label>{{ $tasks->where('completed', true)->count() }} de {{ $tasks->take(4)->count() }} completadas</span><span class="progress-track"><i data-task-progress-bar style="width:{{ $tasks->take(4)->count() ? round($tasks->take(4)->where('completed', true)->count() / $tasks->take(4)->count() * 100) : 0 }}%"></i></span></p><div class="task-apply-row"><button class="btn btn--brand btn--tiny apply-tasks-button" type="button" data-apply-tasks data-endpoint="{{ route('tasks.sync') }}" disabled>Aplicar cambios</button><span class="task-apply-status" data-task-status role="status">Sin cambios pendientes</span></div>
            </section>
            <section class="dash-panel dash-panel--resource-feature"><span class="resource-feature__icon"><svg class="icon"><use href="#a-book"/></svg></span><div><p class="panel-kicker">BIBLIOTECA</p><h2>{{ $resources->count() }} recursos para aprender</h2><p>Materiales compartidos por la comunidad para complementar tus sesiones.</p><button class="text-action" type="button" data-view-link="resources">Explorar recursos <svg class="icon"><use href="#a-arrow"/></svg></button></div></section>
            <section class="dash-panel dash-panel--focus"><span class="focus-orbit" aria-hidden="true"></span><div><p class="panel-kicker">MODO CONCENTRACIÓN</p><h2>Un ratito para ti.</h2><p>Organiza un bloque breve para estudiar o planificar.</p><button class="btn btn--white" type="button" data-view-link="tools">Abrir herramientas</button></div><span class="focus-time">25<span>min</span></span></section>
          </div>
        </section>

        <section class="aula-view" data-view-panel="calendar" hidden>
          <div class="view-title"><div><p class="eyebrow">ORGANIZA TU TIEMPO</p><h1>{{ $user->isTeacher() ? 'Calendario docente' : 'Mi calendario' }}</h1><p>Clases virtuales, tutorías y bloques de estudio en un solo lugar.</p></div></div>
          <div class="calendar-layout"><section class="calendar-card"><div class="calendar-toolbar"><div><p class="panel-kicker">CALENDARIO MENSUAL</p><h2 data-month-label></h2></div><div class="calendar-arrows"><button type="button" data-month-prev aria-label="Mes anterior">‹</button><button type="button" data-month-today>Hoy</button><button type="button" data-month-next aria-label="Mes siguiente">›</button></div></div><div class="calendar-grid calendar-grid--heading" aria-hidden="true"><span>Lun</span><span>Mar</span><span>Mié</span><span>Jue</span><span>Vie</span><span>Sáb</span><span>Dom</span></div><div class="calendar-grid calendar-grid--days" data-calendar-grid></div><div class="calendar-legend"><span><i class="legend-dot"></i>Clase o tutoría</span><span><i class="legend-dot legend-dot--study"></i>Estudio personal</span></div></section>
            <aside class="agenda-card"><div class="agenda-heading"><p class="panel-kicker">TU AGENDA</p><h2 data-agenda-date></h2></div><div class="agenda-list" data-agenda-list></div><div class="panel-empty" data-agenda-empty hidden><span class="empty-round"><svg class="icon"><use href="#a-calendar"/></svg></span><h3>Sin actividades este día</h3><p>Reserva una clase o añade un bloque de estudio para organizarte.</p></div>@if($user->isStudent())<button class="agenda-add" type="button" data-toggle-event-form>+ Añadir bloque de estudio</button>@endif</aside>
          </div>
          @if($user->isStudent())
            <form class="dash-panel event-create-form" method="POST" action="{{ route('calendar.store') }}" data-event-form hidden>@csrf
              <div class="panel-heading"><div><p class="panel-kicker">ACTIVIDAD PERSONAL</p><h2>Añadir bloque virtual</h2></div></div>
              <div class="form-grid"><label class="field"><span>Nombre</span><input name="title" maxlength="120" required placeholder="Ej. Repasar ecuaciones" /></label><label class="field"><span>Curso (opcional)</span><input name="subject" maxlength="60" placeholder="Matemática" /></label></div>
              <div class="form-grid"><label class="field"><span>Fecha y hora</span><input type="datetime-local" name="starts_at" required /></label><label class="field"><span>Enlace de videollamada (opcional)</span><input type="url" name="meeting_url" placeholder="https://..." /></label></div>
              <div class="modal__actions"><button class="btn btn--brand" type="submit">Guardar en calendario</button></div>
            </form>
          @endif
        </section>

        <section class="aula-view" data-view-panel="classes" hidden>
          <div class="view-title"><div><p class="eyebrow">{{ $user->isTeacher() ? 'GESTIONA TUS SESIONES' : 'CLASES DE LA COMUNIDAD' }}</p><h1>{{ $user->isTeacher() ? 'Mis clases virtuales' : 'Explora clases virtuales' }}</h1><p>{{ $user->isTeacher() ? 'Publica una sesión y comparte su enlace con tus estudiantes.' : 'Todas las sesiones son gratuitas y se realizan online.' }}</p></div></div>
          @if($user->isTeacher())
            @if($user->is_verified)
            <form class="dash-panel dashboard-class-form" method="POST" action="{{ route('classes.store') }}">@csrf
              <div class="panel-heading"><div><p class="panel-kicker">NUEVA PUBLICACIÓN</p><h2>Publicar una clase</h2></div><span class="mode-pill mode-pill--online">100% online</span></div>
              <label class="field"><span>Título</span><input name="title" value="{{ old('title') }}" maxlength="120" required placeholder="Ej. Álgebra desde cero" /></label>
              <div class="form-grid"><label class="field"><span>Curso</span><select name="subject" required><option value="">Elige un curso</option>@foreach (['Matemática','Comunicación','Inglés','Física','Química','Historia','Biología','Otro'] as $subject)<option value="{{ $subject }}">{{ $subject }}</option>@endforeach</select></label><label class="field"><span>Grado</span><select name="grade" required><option value="">Elige un grado</option>@foreach (['1'=>'1.º de secundaria','2'=>'2.º de secundaria','3'=>'3.º de secundaria','4'=>'4.º de secundaria','5'=>'5.º de secundaria','Primaria'=>'Primaria','Preuniversitario'=>'Preuniversitario'] as $value=>$label)<option value="{{ $value }}">{{ $label }}</option>@endforeach</select></label></div>
              <label class="field"><span>Descripción</span><textarea name="description" rows="3" maxlength="3000" placeholder="Temas y objetivos de la clase"></textarea></label>
              <div class="form-grid"><label class="field"><span>Fecha y hora</span><input type="datetime-local" name="starts_at" required /></label><label class="field"><span>Duración</span><select name="duration_minutes"><option value="45">45 minutos</option><option value="60" selected>60 minutos</option><option value="90">90 minutos</option><option value="120">120 minutos</option></select></label></div>
              <div class="form-grid"><label class="field"><span>Enlace de videollamada (HTTPS)</span><input type="url" name="meeting_url" required placeholder="https://meet.google.com/..." /></label><label class="field"><span>Cupos</span><input type="number" name="capacity" min="1" max="60" value="10" required /></label></div>
              <div class="form-errors">@foreach(['title','subject','grade','description','starts_at','duration_minutes','meeting_url','capacity'] as $field)@error($field)<p class="form-error">{{ $message }}</p>@enderror @endforeach</div>
              <button class="btn btn--brand" type="submit">Publicar clase</button>
            </form>
            @else
              @if($teacherApplication?->status === 'rejected')
                <div class="admin-pending-notice"><strong>La solicitud requiere cambios</strong><p>{{ $teacherApplication->review_notes ?: 'Revisa y vuelve a enviar tus evidencias para solicitar aprobación.' }}</p></div>
                <form class="dash-panel evidence-resubmit-form" method="POST" action="{{ route('teacher-application.resubmit') }}" enctype="multipart/form-data">@csrf
                  <p class="panel-kicker">REENVIAR EVIDENCIAS</p>
                  <label class="field"><span>Describe tu experiencia</span><textarea name="teacher_statement" rows="3" minlength="20" maxlength="1500" required></textarea></label>
                  <div class="teacher-evidence-list" data-evidence-list>
                    <div class="teacher-evidence-item" data-evidence-row><label class="field"><span>Tipo de evidencia</span><select name="evidences[0][type]" required><option value="">Selecciona el documento</option><option value="dni_anverso">DNI · anverso (imagen)</option><option value="dni_reverso">DNI · reverso (imagen)</option><option value="titulo">Título o grado académico</option><option value="constancia">Constancia de trabajo o estudios</option><option value="experiencia">Evidencia de experiencia docente</option><option value="otro">Otro documento</option></select></label><label class="field"><span>Archivo PDF, JPG o PNG (máx. 1.5 MB)</span><input type="file" name="evidences[0][file]" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" required /></label><button class="evidence-remove" type="button" data-remove-evidence aria-label="Quitar evidencia" disabled>×</button></div>
                  </div>
                  <button class="evidence-add" type="button" data-add-evidence>+ Agregar otra evidencia</button>
                  <template id="teacherEvidenceTemplate"><div class="teacher-evidence-item" data-evidence-row><label class="field"><span>Tipo de evidencia</span><select data-evidence-type required><option value="">Selecciona el documento</option><option value="dni_anverso">DNI · anverso (imagen)</option><option value="dni_reverso">DNI · reverso (imagen)</option><option value="titulo">Título o grado académico</option><option value="constancia">Constancia de trabajo o estudios</option><option value="experiencia">Evidencia de experiencia docente</option><option value="otro">Otro documento</option></select></label><label class="field"><span>Archivo PDF, JPG o PNG (máx. 1.5 MB)</span><input type="file" data-evidence-file accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" required /></label><button class="evidence-remove" type="button" data-remove-evidence aria-label="Quitar evidencia">×</button></div></template>
                  <button class="btn btn--brand" type="submit">Reenviar para revisión</button>
                </form>
              @else
                <div class="admin-pending-notice"><strong>Perfil pendiente de revisión</strong><p>Un administrador debe revisar tus evidencias antes de habilitar la publicación de clases.</p></div>
              @endif
            @endif
            <div class="section-head"><h2 class="section-title" style="font-size:30px">Tus publicaciones</h2></div>
            <div class="class-grid dashboard-class-grid">@forelse($classes as $class)<article class="class-card"><div class="class-card__top"><span class="mode-pill mode-pill--online">Online</span><span class="class-card__kicker">{{ $class->starts_at->format('d/m/Y H:i') }}</span></div><p class="class-card__kicker">{{ $class->subject }} · {{ ctype_digit((string)$class->grade) ? $class->grade.'.º secundaria' : $class->grade }}</p><h3>{{ $class->title }}</h3><p class="class-card__description">{{ $class->description ?: 'Clase de reforzamiento virtual.' }}</p><div class="class-card__meta"><span>{{ $class->confirmed_bookings_count }} / {{ $class->capacity }} cupos reservados</span><span>{{ $class->duration_minutes }} min</span></div><form method="POST" action="{{ route('classes.destroy',$class) }}" class="class-card__foot">@csrf @method('DELETE')<span class="spots"><i></i>{{ $class->is_published ? 'Publicada' : 'Finalizada' }}</span><button class="btn btn--gray btn--tiny" type="submit">Retirar</button></form></article>@empty<div class="class-grid__empty">Todavía no has publicado clases. Completa el formulario para anunciar tu primera sesión virtual.</div>@endforelse</div>
          @else
            <div class="class-grid dashboard-class-grid">@forelse($classes as $class)@php $spotsLeft=max(0,$class->capacity-$class->confirmed_bookings_count); $reservation=$bookings->firstWhere('study_class_id',$class->id); @endphp<article class="class-card"><div class="class-card__top"><span class="mode-pill mode-pill--online">Online</span><span class="class-card__kicker">{{ $class->starts_at->format('d/m/Y H:i') }}</span></div><p class="class-card__kicker">{{ $class->subject }} · {{ ctype_digit((string)$class->grade) ? $class->grade.'.º secundaria' : $class->grade }}</p><h3>{{ $class->title }}</h3><p class="class-card__description">{{ $class->description ?: 'Clase gratuita de reforzamiento virtual.' }}</p><div class="teacher-row"><span class="avatar" style="background:var(--brand)">{{ $class->teacher->initials }}</span><div><strong>{{ $class->teacher->name }}</strong><span>Docente Yachaykuna</span></div>@if($class->teacher->is_verified)<span class="verified-badge" aria-label="Perfil docente verificado"><svg class="icon"><use href="#a-check"/></svg></span>@endif</div><div class="class-card__meta"><span>{{ $class->starts_at->format('d/m H:i') }} · {{ $class->duration_minutes }} min</span><span>{{ $spotsLeft }} cupos libres</span></div><div class="class-card__foot">@if($reservation)<span class="spots"><i></i>Reservada</span><form method="POST" action="{{ route('bookings.destroy',$reservation) }}">@csrf @method('DELETE')<button class="btn btn--gray btn--tiny" type="submit">Cancelar</button></form>@else<form method="POST" action="{{ route('classes.book',$class) }}">@csrf<button class="btn btn--brand btn--tiny" type="submit" {{ $spotsLeft===0?'disabled':'' }}>Reservar</button></form>@endif</div></article>@empty<div class="class-grid__empty">No hay clases disponibles por ahora. Vuelve pronto; los docentes publican nuevos horarios.</div>@endforelse</div>
          @endif
        </section>

        <section class="aula-view" data-view-panel="resources" hidden>
          <div class="view-title"><div><p class="eyebrow">BIBLIOTECA YACHAYKUNA</p><h1>Recursos para aprender</h1><p>Materiales de apoyo compartidos por docentes.</p></div></div>
          <div class="resource-tools"><label class="resource-search"><svg class="icon"><use href="#a-search"/></svg><span class="sr-only">Buscar recursos</span><input type="search" placeholder="Buscar por tema o curso" data-resource-search /></label><div class="resource-filters" role="group" aria-label="Filtrar recursos"><button class="is-active" type="button" data-resource-filter="all" aria-pressed="true">Todos</button>@foreach(['Matemática','Comunicación','Inglés','Física','Química','Historia'] as $subject)<button type="button" data-resource-filter="{{ Str::slug($subject) }}" aria-pressed="false">{{ $subject }}</button>@endforeach</div></div>
          <div class="resource-grid" data-resource-grid>@forelse($resources as $resource)<article class="resource-card" data-category="{{ Str::slug($resource->subject) }}" data-search="{{ $resource->title }} {{ $resource->subject }} {{ $resource->summary }}"><div class="resource-art resource-art--math"><span>{{ $resource->subject }}</span><b>Y+</b></div><div class="resource-card__body"><span class="resource-tag">{{ $resource->subject }} · {{ $resource->file_type }}</span><h2>{{ $resource->title }}</h2><p>{{ $resource->summary }}</p><div class="resource-card__foot">@if($resource->file_path)<a href="{{ route('resources.download',$resource) }}"><svg class="icon"><use href="#a-download"/></svg>Descargar PDF</a>@endif @if($resource->external_url)<a href="{{ $resource->external_url }}" target="_blank" rel="noopener noreferrer">Abrir enlace</a>@endif @if(!$resource->file_path && !$resource->external_url)<button type="button" data-resource-content="{{ $resource->content }}">Leer material</button>@endif<span>{{ $resource->owner?->name ?: 'Biblioteca' }}</span></div></div></article>@empty<div class="class-grid__empty">Todavía no hay recursos publicados.</div>@endforelse</div>
          <div class="resource-no-results" data-resource-empty hidden><h2>No encontramos ese recurso.</h2><p>Prueba con otro término o materia.</p></div>
          @if($user->isTeacher() && $user->is_verified)<form class="dash-panel resource-upload-form" method="POST" action="{{ route('resources.store') }}" enctype="multipart/form-data">@csrf<div class="panel-heading"><div><p class="panel-kicker">COMPARTE CON LA COMUNIDAD</p><h2>Subir un recurso PDF</h2></div></div><div class="form-grid"><label class="field"><span>Título</span><input name="title" maxlength="140" required /></label><label class="field"><span>Curso</span><select name="subject" required>@foreach(['Matemática','Comunicación','Inglés','Física','Química','Historia','Biología','Otro'] as $subject)<option>{{ $subject }}</option>@endforeach</select></label></div><label class="field"><span>Descripción</span><input name="summary" maxlength="280" required /></label><label class="field"><span>Archivo PDF (máx. 10 MB)</span><input name="file" type="file" accept="application/pdf,.pdf" /></label><label class="field"><span>Enlace HTTPS complementario (opcional)</span><input name="external_url" type="url" placeholder="https://..." /></label><p class="form-hint">Puedes adjuntar un PDF, compartir un enlace o incluir ambos en el mismo recurso.</p><div class="form-errors">@foreach(['title','subject','summary','file','external_url'] as $field)@error($field)<p class="form-error">{{ $message }}</p>@enderror @endforeach</div><button class="btn btn--brand" type="submit">Compartir recurso</button></form>@elseif($user->isTeacher())<div class="admin-pending-notice"><strong>Perfil pendiente de revisión</strong><p>Un administrador debe verificar tu cuenta antes de que compartas materiales.</p></div>@endif
        </section>

        <section class="aula-view" data-view-panel="tools" hidden>
          <div class="view-title"><div><p class="eyebrow">ORGANIZA Y AVANZA</p><h1>Herramientas de estudio</h1><p>Temporizador, notas personales y tareas sincronizadas con tu cuenta.</p></div></div>
          <div class="tools-grid">
            <section class="tool-card tool-card--timer"><div class="tool-card__head"><span class="tool-icon tool-icon--green"><svg class="icon"><use href="#a-clock"/></svg></span><div><p class="panel-kicker">POMODORO</p><h2>Enfócate por 25 minutos</h2></div></div><p>Elige una tarea y avanza sin distracciones.</p><div class="timer-display" data-timer-display>25:00</div><div class="timer-presets" role="group" aria-label="Duración del temporizador"><button class="is-active" type="button" data-minutes="25">25 min</button><button type="button" data-minutes="15">15 min</button><button type="button" data-minutes="5">5 min</button></div><div class="timer-actions"><button class="btn btn--brand" type="button" data-timer-toggle>Empezar</button><button class="btn btn--gray" type="button" data-timer-reset>Reiniciar</button></div><p class="timer-status" data-timer-status role="status">Listo cuando tú lo estés.</p></section>
            <section class="tool-card tool-card--notes"><div class="tool-card__head"><span class="tool-icon tool-icon--amber"><svg class="icon"><use href="#a-file"/></svg></span><div><p class="panel-kicker">CUADERNO RÁPIDO</p><h2>Guarda tus ideas</h2></div></div><p>Estas notas privadas se guardan en tu cuenta.</p><form method="POST" action="{{ route('notes.update') }}" data-notes-form>@csrf @method('PUT')<label class="sr-only" for="studyNotes">Notas personales</label><textarea id="studyNotes" name="content" rows="7" maxlength="12000" placeholder="Hoy aprendí que…" data-notes>{{ $note->content }}</textarea><div class="notes-foot"><span data-notes-status role="status">Guardado en tu cuenta</span><span><b data-notes-count>{{ mb_strlen($note->content ?? '') }}</b>/12000</span></div></form></section>
            <section class="tool-card tool-card--calculator"><div class="tool-card__head"><span class="tool-icon tool-icon--blue"><svg class="icon"><use href="#a-spark"/></svg></span><div><p class="panel-kicker">CÁLCULO RÁPIDO</p><h2>Calculadora</h2></div></div><p>Operaciones básicas para tus ejercicios.</p><label class="sr-only" for="calculatorInput">Operación matemática</label><input class="calculator-input" id="calculatorInput" type="text" inputmode="decimal" placeholder="Ej. (24 + 6) ÷ 3" data-calc-input /><div class="calculator-result" aria-live="polite"><span>Resultado</span><strong data-calc-result>—</strong></div><p class="calculator-hint" data-calc-hint>Se procesa en este dispositivo.</p></section>
            <section class="tool-card tool-card--checklist"><div class="tool-card__head"><span class="tool-icon tool-icon--purple"><svg class="icon"><use href="#a-check"/></svg></span><div><p class="panel-kicker">TAREAS DE TU CUENTA</p><h2>Mis pendientes</h2></div></div><div class="checklist" data-task-group><p class="task-group-empty" data-task-empty hidden>¡Todo listo! No tienes pendientes por ahora.</p>@foreach($tasks as $task)<form method="POST" action="{{ route('tasks.update',$task) }}" data-task-form data-task-id="{{ $task->id }}">@csrf @method('PATCH')<input type="hidden" name="completed" value="{{ $task->completed ? 1 : 0 }}" data-task-value /><label><input type="checkbox" data-task-complete {{ $task->completed?'checked':'' }}><span class="checklist-box"><svg class="icon"><use href="#a-check"/></svg></span><span>{{ $task->title }}</span></label><button class="task-save-fallback" type="submit">Guardar</button></form>@endforeach</div><div class="checklist-progress"><span data-task-progress-label>{{ $tasks->where('completed', true)->count() }} de {{ $tasks->count() }} completadas</span><span class="progress-track"><i data-task-progress-bar style="width:{{ $tasks->count() ? round($tasks->where('completed', true)->count() / $tasks->count() * 100) : 0 }}%"></i></span></div><div class="task-apply-row"><button class="btn btn--brand btn--tiny apply-tasks-button" type="button" data-apply-tasks data-endpoint="{{ route('tasks.sync') }}" disabled>Aplicar cambios</button><span class="task-apply-status" data-task-status role="status">Sin cambios pendientes</span></div><form class="quick-task-form" method="POST" action="{{ route('tasks.store') }}">@csrf<label class="field"><span>Añadir pendiente</span><input name="title" maxlength="160" required placeholder="Ej. Repasar vocabulario" /></label><button class="btn btn--gray btn--tiny" type="submit">Añadir tarea</button></form></section>
          </div>
        </section>

        <footer class="aula-footer"><span>© {{ now()->year }} Yachaykuna Cusco</span><a href="{{ route('home') }}">Volver a la página principal</a></footer>
      </main>
    </div>
  </div>
  <script>window.YachaykunaCalendar = {{ \Illuminate\Support\Js::from($calendarItems) }};</script>
  <div class="toast" id="aulaToast" role="status" aria-live="polite"></div>
  <script src="{{ asset('js/flash.js') }}?v={{ filemtime(public_path('js/flash.js')) }}" defer></script>
  <script src="{{ asset('js/aula.js') }}?v={{ filemtime(public_path('js/aula.js')) }}" defer></script>
</body>
</html>
