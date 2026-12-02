<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Yachaykuna Cusco — Clases virtuales gratuitas</title>
  <meta name="description" content="Yachaykuna Cusco conecta a docentes y tutores con estudiantes que necesitan reforzamiento académico. Encuentra clases virtuales gratuitas por curso y grado." />
  <meta name="theme-color" content="#f5f5f7" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml" />
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v={{ filemtime(public_path('css/styles.css')) }}" />
  <link rel="stylesheet" href="{{ asset('css/aula.css') }}?v={{ filemtime(public_path('css/aula.css')) }}" />
  <script>document.documentElement.classList.add("js");</script>
  <noscript>
    <style>
      .faq__a { grid-template-rows: 1fr; }
      .tabs { display: none; }
      .tab-panel[hidden] { display: block !important; margin-top: 22px; }
    </style>
  </noscript>
</head>
<body>
  <a class="skip-link" href="#main">Saltar al contenido</a>
  <div class="scroll-progress" aria-hidden="true"><span></span></div>
  @if (session('status'))
    <div class="server-flash" role="status">{{ session('status') }}</div>
  @endif
  @if ($errors->any())
    <div class="server-flash server-flash--error" role="alert">{{ $errors->first() }}</div>
  @endif

  <svg class="svg-sprite" aria-hidden="true" focusable="false">
    <defs>
      <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></symbol>
      <symbol id="i-chevron" viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></symbol>
      <symbol id="i-check" viewBox="0 0 24 24"><path d="m5 13 4 4L19 7"/></symbol>
      <symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
      <symbol id="i-check-circle" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></symbol>
      <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></symbol>
      <symbol id="i-pin" viewBox="0 0 24 24"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></symbol>
      <symbol id="i-video" viewBox="0 0 24 24"><rect x="3" y="6" width="13" height="12" rx="3"/><path d="m16 10 5-3v10l-5-3"/></symbol>
      <symbol id="i-bookmark" viewBox="0 0 24 24"><path d="M6 4h12v17l-6-4-6 4V4Z"/></symbol>
      <symbol id="i-book" viewBox="0 0 24 24"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21.5V5.5Z"/><path d="M4 18.5A2.5 2.5 0 0 1 6.5 16H20"/></symbol>
      <symbol id="i-globe" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3.5 3 14.5 0 18M12 3c-3 3.5-3 14.5 0 18"/></symbol>
      <symbol id="i-flask" viewBox="0 0 24 24"><path d="M9 3h6M10 3v6l-5 8.5A2 2 0 0 0 6.7 21h10.6a2 2 0 0 0 1.7-3.5L14 9V3"/><path d="M7.5 15h9"/></symbol>
      <symbol id="i-atom" viewBox="0 0 24 24"><circle cx="12" cy="12" r="2.2"/><ellipse cx="12" cy="12" rx="9" ry="3.8"/><ellipse cx="12" cy="12" rx="9" ry="3.8" transform="rotate(60 12 12)"/><ellipse cx="12" cy="12" rx="9" ry="3.8" transform="rotate(120 12 12)"/></symbol>
      <symbol id="i-landmark" viewBox="0 0 24 24"><path d="M3 21h18M5 21V10M19 21V10M9 21V10M15 21V10M12 3l9 5H3l9-5Z"/></symbol>
      <symbol id="i-users" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></symbol>
      <symbol id="i-calendar" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 10h18"/></symbol>
      <symbol id="i-spark" viewBox="0 0 24 24"><path d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3Z"/></symbol>
      <symbol id="i-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m3 7 9 6 9-6"/></symbol>
      <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
      <symbol id="i-message" viewBox="0 0 24 24"><path d="M21 11.5a8.5 8.5 0 0 1-12.3 7.6L3 21l1.9-5.7A8.5 8.5 0 1 1 21 11.5Z"/></symbol>
      <symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 3 5 6v6c0 4.5 3 7.5 7 9 4-1.5 7-4.5 7-9V6l-7-3Z"/><path d="m9 12 2 2 4-4"/></symbol>
      <symbol id="i-mountain" viewBox="0 0 24 24"><path d="m3 19 6-11 4 7 3-4 5 8H3Z"/></symbol>
      <symbol id="i-star" viewBox="0 0 24 24"><path fill="currentColor" stroke="none" d="m12 2.6 2.9 5.9 6.5.9-4.7 4.6 1.1 6.4-5.8-3-5.8 3 1.1-6.4L2.6 9.4l6.5-.9L12 2.6Z"/></symbol>
    </defs>
  </svg>

  <header class="site-header" id="siteHeader">
    <div class="container nav">
      <a class="brand" href="#main" aria-label="Yachaykuna Cusco — inicio">
        <svg class="brand__mark" viewBox="0 0 32 32" aria-hidden="true">
          <defs>
            <linearGradient id="brandGrad" x1="0" y1="0" x2="1" y2="1">
              <stop offset="0" stop-color="#0a7a68" />
              <stop offset="1" stop-color="#c97a35" />
            </linearGradient>
          </defs>
          <rect width="32" height="32" rx="9" fill="url(#brandGrad)" />
          <path d="M16 5.5 18.6 13.4 26.5 16l-7.9 2.6L16 26.5l-2.6-7.9L5.5 16l7.9-2.6L16 5.5Z" fill="#fff" />
          <circle cx="16" cy="16" r="1.7" fill="#0a5f52" />
        </svg>
        <span class="brand__name">Yachaykuna</span>
        <span class="brand__place">Cusco</span>
      </a>

      <nav class="nav__links" aria-label="Principal">
        <a href="#explorar">Explorar clases</a>
        <a href="#como-funciona">Cómo funciona</a>
        <a href="#docentes">Docentes</a>
        <a href="#comunidad">Comunidad</a>
      </nav>

      <div class="nav__actions">
        @guest
          <button class="btn btn--brand btn--small nav__publish" type="button" data-open-auth="login">Ingresar</button>
        @else
          <a class="nav__login" href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}">{{ auth()->user()->isAdmin() ? 'Administración' : 'Mi aula' }}</a>
          <form method="POST" action="{{ route('logout') }}" class="nav__logout-form">
            @csrf
            <button class="nav__login" type="submit">Salir</button>
          </form>
        @endguest
        <button class="menu-btn" type="button" id="menuBtn" aria-label="Abrir menú" aria-expanded="false" aria-controls="mobileMenu">
          <span class="menu-btn__bars" aria-hidden="true"><i></i><i></i></span>
        </button>
      </div>
    </div>
  </header>

  <div class="mobile-menu" id="mobileMenu" aria-hidden="true">
    <nav class="mobile-menu__nav" aria-label="Menú móvil">
      <a href="#explorar">Explorar clases</a>
      <a href="#como-funciona">Cómo funciona</a>
      <a href="#docentes">Docentes</a>
      <a href="#comunidad">Comunidad</a>
      <a href="#faq">Preguntas frecuentes</a>
    </nav>
    <div class="mobile-menu__foot">
      @guest
        <button class="btn btn--brand btn--block" type="button" data-open-auth="login">Ingresar</button>
        <button class="mobile-menu__login" type="button" data-open-auth="register">Crear una cuenta</button>
      @else
        <a class="btn btn--brand btn--block" href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}">{{ auth()->user()->isAdmin() ? 'Abrir administración' : 'Ir a mi aula' }}</a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="mobile-menu__login" type="submit">Cerrar sesión</button>
        </form>
      @endguest
      <p>Clases gratuitas en Cusco y online.</p>
    </div>
  </div>

  <main id="main">
    <!-- Hero -->
    <section class="hero">
      <div class="hero__glow" aria-hidden="true"></div>
      <div class="container hero__inner">
        <div class="hero__copy">
          <p class="eyebrow eyebrow--brand reveal"><span class="pulse-dot" aria-hidden="true"></span> Comunidad educativa · Cusco</p>
          <h1 class="hero__title reveal" style="--delay:.05s">Aprender es<br /><em>para todos.</em></h1>
          <p class="hero__subtitle reveal" style="--delay:.1s">Clases virtuales y gratuitas de reforzamiento para estudiantes de Cusco. Encuentra al docente indicado, elige tu horario y aprende desde donde estés.</p>

          <div class="hero__ctas reveal" style="--delay:.15s">
            <a class="btn btn--brand" href="#explorar">Explorar clases</a>
            <button class="link-cta" type="button" data-open-publish>Publicar una clase
              <svg class="icon icon--chevron" aria-hidden="true"><use href="#i-chevron"/></svg>
            </button>
          </div>

          <form class="hero-search reveal" id="heroSearch" role="search" aria-label="Buscar clases gratuitas" style="--delay:.2s">
            <div class="hero-search__row">
              <div class="hero-search__field">
                <svg class="icon" aria-hidden="true"><use href="#i-search"/></svg>
                <label class="sr-only" for="heroSubject">Curso o materia</label>
                <input id="heroSubject" name="subject" type="search" placeholder="¿Qué quieres aprender?" autocomplete="off" />
              </div>
              <button class="btn btn--brand" type="submit">Buscar</button>
            </div>
            <div class="hero-search__filters">
              <label class="mini-field">
                <span>Grado</span>
                <select id="heroGrade">
                  <option value="all">Todos los grados</option>
                  <option value="1">1.º de secundaria</option>
                  <option value="2">2.º de secundaria</option>
                  <option value="3">3.º de secundaria</option>
                  <option value="4">4.º de secundaria</option>
                  <option value="5">5.º de secundaria</option>
                </select>
              </label>
              <label class="mini-field">
                <span>Modalidad</span>
                <strong>100% virtual</strong>
              </label>
            </div>
            <div class="hero-search__chips">
              <span>Populares</span>
              <button type="button" data-quick="Matemática">Matemática</button>
              <button type="button" data-quick="Comunicación">Comunicación</button>
              <button type="button" data-quick="Inglés">Inglés</button>
              <button type="button" data-quick="Física">Física</button>
            </div>
          </form>

          <div class="hero-proof reveal" style="--delay:.25s">
            <div class="avatar-stack" aria-hidden="true">
              <span class="avatar avatar--andrea">AM</span>
              <span class="avatar avatar--rosa">RQ</span>
              <span class="avatar avatar--luis">LH</span>
              <span class="avatar avatar--maria">MC</span>
              <span class="avatar avatar--more">+</span>
            </div>
            <div>
              <div class="rating-line"><strong>{{ number_format($classCount) }}</strong><span>clases publicadas</span></div>
              <p><strong>{{ number_format($studentCount) }}</strong> estudiantes registrados</p>
            </div>
          </div>
        </div>

        <div class="hero__visual reveal" style="--delay:.15s" aria-hidden="true">
          <div class="hero-stage">
            <span class="stage-ring stage-ring--1"></span>
            <span class="stage-ring stage-ring--2"></span>
            <span class="stage-sun"></span>
          </div>

          <div class="app-window">
            <div class="app-window__bar">
              <span class="window-dots"><i></i><i></i><i></i></span>
              <span class="app-window__label">Mi agenda</span>
              <span class="app-window__date">Hoy</span>
            </div>
            <div class="app-window__body">
              <div class="app-greeting">
                <div>
                  <p>Hola, Andrea</p>
                  <span>Martes, 12 de mayo</span>
                </div>
                <span class="avatar avatar--andrea">AM</span>
              </div>

              <div class="week-strip">
                <span class="week-day"><small>L</small><b>11</b></span>
                <span class="week-day is-active"><small>M</small><b>12</b></span>
                <span class="week-day"><small>X</small><b>13</b></span>
                <span class="week-day"><small>J</small><b>14</b></span>
                <span class="week-day"><small>V</small><b>15</b></span>
                <span class="week-day"><small>S</small><b>16</b></span>
                <span class="week-day"><small>D</small><b>17</b></span>
              </div>

              <div class="next-class">
                <div class="next-class__top">
                  <span class="live-pill"><i></i> En 30 min</span>
                  <span class="next-class__mode">Online</span>
                </div>
                <div class="next-class__subject">
                  <span class="subject-badge subject-badge--math"><svg class="icon" aria-hidden="true"><use href="#i-book"/></svg></span>
                  <div>
                    <h3>Reforzamiento de Matemática</h3>
                    <p>Cálculo I · 5.º de secundaria</p>
                  </div>
                </div>
                <div class="next-class__teacher">
                  <span class="avatar avatar--rosa">RQ</span>
                  <div>
                    <strong>Rosa Quispe</strong>
                    <span>Docente verificada</span>
                  </div>
                  <svg class="verified-icon" aria-hidden="true"><use href="#i-check-circle"/></svg>
                </div>
                <div class="next-class__bottom">
                  <span class="next-class__time"><svg class="icon" aria-hidden="true"><use href="#i-clock"/></svg> 4:30 – 5:30 p. m.</span>
                  <span class="btn btn--white btn--tiny">Entrar</span>
                </div>
              </div>

              <div class="app-mini-grid">
                <div class="app-mini">
                  <span class="app-mini__icon app-mini__icon--brand"><svg class="icon" aria-hidden="true"><use href="#i-calendar"/></svg></span>
                  <div><strong>4</strong><p>clases esta semana</p></div>
                </div>
                <div class="app-mini">
                  <span class="app-mini__icon app-mini__icon--warm"><svg class="icon" aria-hidden="true"><use href="#i-spark"/></svg></span>
                  <div><strong>92%</strong><p>asistencia</p></div>
                </div>
              </div>
            </div>
          </div>

          <div class="float-badge float-badge--verified">
            <span class="float-badge__icon"><svg class="icon" aria-hidden="true"><use href="#i-check"/></svg></span>
            Docente verificado
          </div>

          <div class="float-card float-card--review">
            <div class="rating-line"><span class="stars">★★★★★</span><strong>4.9</strong></div>
            <p>+320 reseñas de la comunidad</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Subjects marquee -->
    <div class="marquee" aria-hidden="true">
      <div class="marquee__track">
        <div class="marquee__group">
          <span>Matemática</span><span>Comunicación</span><span>Inglés</span><span>Física</span><span>Química</span><span>Historia</span><span>Biología</span><span>Razonamiento verbal</span><span>Arte</span><span>Música</span>
        </div>
        <div class="marquee__group">
          <span>Matemática</span><span>Comunicación</span><span>Inglés</span><span>Física</span><span>Química</span><span>Historia</span><span>Biología</span><span>Razonamiento verbal</span><span>Arte</span><span>Música</span>
        </div>
      </div>
    </div>

    <!-- Explore classes -->
    <section class="section explore" id="explorar">
      <div class="container">
        <div class="section-head section-head--split reveal">
          <div>
            <p class="eyebrow">Explorar</p>
            <h2 class="section-title">Tu próxima clase<br />está aquí.</h2>
          </div>
          <p class="lede">Filtra por curso o grado. Todas las clases son virtuales y gratuitas; reserva tu cupo directamente desde aquí.</p>
        </div>

        <div class="explore-toolbar reveal" style="--delay:.08s">
          <div class="toolbar__row">
            <div class="toolbar__search">
              <svg class="icon" aria-hidden="true"><use href="#i-search"/></svg>
              <label class="sr-only" for="classSearch">Buscar por curso, tema o docente</label>
              <input id="classSearch" type="search" placeholder="Busca por curso, tema o docente" autocomplete="off" />
            </div>
            <label class="select-wrap">
              <span class="sr-only">Filtrar por grado</span>
              <select id="gradeFilter">
                <option value="all">Todos los grados</option>
                <option value="1">1.º de secundaria</option>
                <option value="2">2.º de secundaria</option>
                <option value="3">3.º de secundaria</option>
                <option value="4">4.º de secundaria</option>
                <option value="5">5.º de secundaria</option>
              </select>
              <svg class="icon" aria-hidden="true"><use href="#i-chevron"/></svg>
            </label>
            <p class="online-only-note"><span aria-hidden="true"></span> Todas las clases son virtuales</p>
          </div>

          <div class="chips" role="group" aria-label="Filtrar por curso">
            <button type="button" class="chip is-active" data-subject="all" aria-pressed="true">Todas</button>
            <button type="button" class="chip" data-subject="matematica" aria-pressed="false"><span class="chip__dot chip__dot--math"></span>Matemática</button>
            <button type="button" class="chip" data-subject="comunicacion" aria-pressed="false"><span class="chip__dot chip__dot--comm"></span>Comunicación</button>
            <button type="button" class="chip" data-subject="ingles" aria-pressed="false"><span class="chip__dot chip__dot--eng"></span>Inglés</button>
            <button type="button" class="chip" data-subject="fisica" aria-pressed="false"><span class="chip__dot chip__dot--phys"></span>Física</button>
            <button type="button" class="chip" data-subject="quimica" aria-pressed="false"><span class="chip__dot chip__dot--chem"></span>Química</button>
            <button type="button" class="chip" data-subject="historia" aria-pressed="false"><span class="chip__dot chip__dot--hist"></span>Historia</button>
          </div>
        </div>

        <div class="results-bar">
          <p id="resultsCount" role="status" aria-live="polite">{{ $classes->count() }} {{ $classes->count() === 1 ? 'clase gratuita' : 'clases gratuitas' }}</p>
          <button class="clear-filters" id="clearFilters" type="button">Limpiar filtros</button>
        </div>

        <div class="class-grid" id="classGrid">
          @forelse ($classes as $class)
            @php
              $subjectKey = \Illuminate\Support\Str::slug($class->subject);
              $visualKey = match ($subjectKey) {
                'matematica' => 'math', 'comunicacion' => 'comm', 'ingles' => 'eng',
                'fisica' => 'phys', 'quimica' => 'chem', 'historia' => 'hist', default => 'math',
              };
              $subjectIcon = match ($visualKey) {
                'comm' => 'message', 'eng' => 'globe', 'phys' => 'atom', 'chem' => 'flask',
                'hist' => 'landmark', default => 'book',
              };
              $spotsLeft = max(0, $class->capacity - $class->confirmed_bookings_count);
              $gradeLabel = ctype_digit((string) $class->grade)
                ? $class->grade.'.º de secundaria'
                : $class->grade;
            @endphp
            <article class="class-card reveal" data-subject="{{ $subjectKey }}" data-grade="{{ $class->grade }}"
              data-search="{{ $class->title }} {{ $class->subject }} {{ $class->grade }} {{ $class->teacher->name }} {{ $class->description }} online virtual"
              data-title="{{ $class->title }}" data-teacher="{{ $class->teacher->name }}"
              data-schedule="{{ $class->starts_at->format('d/m H:i') }}"
              data-place="Online · Enlace virtual" data-grade-label="{{ $gradeLabel }}" data-spots="{{ $spotsLeft }}"
              data-booking-url="{{ route('classes.book', $class) }}">
              <div class="class-card__top">
                <span class="subject-badge subject-badge--{{ $visualKey }}" aria-hidden="true"><svg class="icon"><use href="#i-{{ $subjectIcon }}"/></svg></span>
                <span class="mode-pill mode-pill--online">Online</span>
                @guest
                  <button class="save-btn" type="button" data-open-auth="login" aria-label="Ingresa para guardar la clase: {{ $class->title }}"><svg class="icon" aria-hidden="true"><use href="#i-bookmark"/></svg></button>
                @else
                  @if (auth()->user()->isStudent())
                    <button class="save-btn" type="button" data-bookmark data-bookmark-url="{{ route('classes.bookmark', $class) }}" aria-pressed="{{ in_array($class->id, $savedClassIds, true) ? 'true' : 'false' }}" aria-label="Guardar clase: {{ $class->title }}"><svg class="icon" aria-hidden="true"><use href="#i-bookmark"/></svg></button>
                  @else
                    <button class="save-btn" type="button" disabled aria-label="Solo estudiantes guardan clases"><svg class="icon" aria-hidden="true"><use href="#i-bookmark"/></svg></button>
                  @endif
                @endguest
              </div>
              <p class="class-card__kicker">{{ $class->subject }} · {{ $gradeLabel }}</p>
              <h3>{{ $class->title }}</h3>
              <div class="teacher-row">
                <span class="avatar" style="background:linear-gradient(135deg,var(--brand),#52c7ae)" aria-hidden="true">{{ $class->teacher->initials }}</span>
                <div><strong>{{ $class->teacher->name }}</strong><span>Docente · Comunidad Yachaykuna</span></div>
                @if($class->teacher->is_verified)<span class="verified-badge" aria-label="Perfil docente verificado"><svg class="icon" aria-hidden="true"><use href="#i-check"/></svg></span>@endif
              </div>
              <div class="class-card__meta">
                <span><svg class="icon" aria-hidden="true"><use href="#i-clock"/></svg>{{ $class->starts_at->format('d/m · H:i') }}</span>
                <span><svg class="icon" aria-hidden="true"><use href="#i-video"/></svg>Online</span>
              </div>
              <div class="class-card__foot">
                <span class="spots {{ $spotsLeft < 4 ? 'spots--low' : '' }}"><i></i>{{ $spotsLeft }} cupos libres</span>
                @auth
                  @if (auth()->user()->isStudent())
                    <button class="btn btn--brand btn--tiny" type="button" data-book {{ $spotsLeft === 0 ? 'disabled' : '' }}>{{ $spotsLeft === 0 ? 'Sin cupos' : 'Reservar' }}</button>
                  @else
                    <a class="btn btn--gray btn--tiny" href="{{ route('dashboard') }}">Ver mi aula</a>
                  @endif
                @else
                  <button class="btn btn--brand btn--tiny" type="button" data-book {{ $spotsLeft === 0 ? 'disabled' : '' }}>{{ $spotsLeft === 0 ? 'Sin cupos' : 'Reservar' }}</button>
                @endauth
              </div>
            </article>
          @empty
            <p class="class-grid__empty">Todavía no hay clases publicadas. Vuelve pronto o crea una cuenta docente para compartir la primera.</p>
          @endforelse
        </div>

        <div class="empty-state" id="emptyState" hidden>
          <span class="empty-state__icon" aria-hidden="true"><svg class="icon"><use href="#i-search"/></svg></span>
          <h3>No encontramos clases con esos filtros.</h3>
          <p>Prueba con otro curso o grado. La comunidad publica nuevas clases virtuales cada semana.</p>
          <button class="btn btn--gray" id="emptyClear" type="button">Ver todas las clases</button>
        </div>
      </div>
    </section>

    <!-- How it works -->
    <section class="section how" id="como-funciona">
      <div class="container">
        <div class="section-head section-head--center reveal">
          <p class="eyebrow">Cómo funciona</p>
          <h2 class="section-title">Simple para aprender.<br />Simple para enseñar.</h2>
          <p class="lede">Sin registros complicados ni costos ocultos. Elige tu camino y empieza hoy.</p>
        </div>

        <div class="tabs-wrap reveal" style="--delay:.08s">
          <div class="tabs" role="tablist" aria-label="Elige tu perfil">
            <button class="tab is-active" id="tab-student" type="button" role="tab" aria-selected="true" aria-controls="panel-student" tabindex="0">
              <svg class="icon" aria-hidden="true"><use href="#i-book"/></svg> Soy estudiante
            </button>
            <button class="tab" id="tab-teacher" type="button" role="tab" aria-selected="false" aria-controls="panel-teacher" tabindex="-1">
              <svg class="icon" aria-hidden="true"><use href="#i-users"/></svg> Soy docente
            </button>
          </div>

          <div class="tab-panel" id="panel-student" role="tabpanel" aria-labelledby="tab-student" tabindex="0">
            <div class="how-card">
              <div class="how-copy">
                <p class="how-kicker">Para estudiantes</p>
                <h3>Encuentra apoyo en tres pasos.</h3>
                <ol class="steps">
                  <li class="step">
                    <span class="step__num">1</span>
                    <div><h4>Cuenta qué necesitas</h4><p>Busca por curso o grado. También puedes explorar por materia.</p></div>
                  </li>
                  <li class="step">
                    <span class="step__num">2</span>
                    <div><h4>Elige tu clase</h4><p>Compara docentes, horarios y cupos disponibles. Guarda tus favoritas.</p></div>
                  </li>
                  <li class="step">
                    <span class="step__num">3</span>
                    <div><h4>Reserva gratis</h4><p>Confirma tu cupo y recibe el enlace o la dirección de la clase.</p></div>
                  </li>
                </ol>
                <a class="link-cta" href="#explorar">Explorar clases
                  <svg class="icon icon--chevron" aria-hidden="true"><use href="#i-chevron"/></svg>
                </a>
              </div>

              <div class="how-visual" aria-hidden="true">
                <div class="mini-search">
                  <svg class="icon"><use href="#i-search"/></svg>
                  <span>Física · 4.º secundaria</span>
                  <kbd>↵</kbd>
                </div>
                <div class="mini-result">
                  <div class="mini-result__top">
                    <span class="subject-badge subject-badge--phys"><svg class="icon"><use href="#i-atom"/></svg></span>
                    <span class="mini-result__tag">Online</span>
                  </div>
                  <h4>Cinemática sin miedo</h4>
                  <p class="mini-result__teacher"><span class="avatar avatar--diego">DC</span> Diego Cárdenas</p>
                  <div class="mini-result__meta">
                    <span><svg class="icon"><use href="#i-clock"/></svg>Vie, 4:00 p. m.</span>
                    <span><svg class="icon"><use href="#i-users"/></svg>3 cupos</span>
                  </div>
                  <span class="btn btn--brand btn--tiny btn--block">Reservar</span>
                </div>
                <span class="mini-toast"><svg class="icon"><use href="#i-check-circle"/></svg> Cupo reservado</span>
              </div>
            </div>
          </div>

          <div class="tab-panel" id="panel-teacher" role="tabpanel" aria-labelledby="tab-teacher" tabindex="0" hidden>
            <div class="how-card">
              <div class="how-copy">
                <p class="how-kicker">Para docentes y tutores</p>
                <h3>Comparte tu conocimiento en tres pasos.</h3>
                <ol class="steps">
                  <li class="step">
                    <span class="step__num">1</span>
                    <div><h4>Crea tu perfil</h4><p>Cuéntanos qué enseñas, tu formación y tu experiencia.</p></div>
                  </li>
                  <li class="step">
                    <span class="step__num">2</span>
                    <div><h4>Publica tus horarios</h4><p>Elige curso, grado y cupos. Todas tus sesiones serán virtuales.</p></div>
                  </li>
                  <li class="step">
                    <span class="step__num">3</span>
                    <div><h4>Enseña y conecta</h4><p>Recibe reservas, conoce a tus estudiantes y haz crecer tu comunidad.</p></div>
                  </li>
                </ol>
                <button class="link-cta" type="button" data-open-publish>Publicar una clase
                  <svg class="icon icon--chevron" aria-hidden="true"><use href="#i-chevron"/></svg>
                </button>
              </div>

              <div class="how-visual" aria-hidden="true">
                <div class="mini-publish">
                  <div class="mini-publish__bar">
                    <span class="window-dots"><i></i><i></i><i></i></span>
                    <span>Nueva clase</span>
                  </div>
                  <div class="mini-publish__body">
                    <div class="mini-publish__head">
                      <span class="subject-badge subject-badge--math"><svg class="icon"><use href="#i-book"/></svg></span>
                      <div><p>Vista previa</p><h4>Álgebra para 4.º</h4></div>
                      <span class="draft-pill">Borrador</span>
                    </div>
                    <div class="mini-field-row"><span>Curso</span><strong>Álgebra</strong></div>
                    <div class="mini-field-row"><span>Grado</span><strong>4.º de secundaria</strong></div>
                    <div class="mini-field-row"><span>Horario</span><strong>Mar y Jue · 4:30 p. m.</strong></div>
                    <div class="mini-field-row"><span>Cupos</span><strong>8 estudiantes</strong></div>
                    <span class="btn btn--brand btn--tiny btn--block">Publicar clase</span>
                  </div>
                </div>
                <span class="mini-toast mini-toast--warm"><svg class="icon"><use href="#i-check-circle"/></svg> Clase publicada</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Bento features -->
    <section class="section bento-section" id="beneficios">
      <div class="container">
        <div class="section-head reveal">
          <p class="eyebrow">Todo en un solo lugar</p>
          <h2 class="section-title">Menos fricción.<br />Más aprendizaje.</h2>
          <p class="lede">Diseñamos cada detalle para que encontrar o compartir una clase sea tan fácil como enviar un mensaje.</p>
        </div>

        <div class="bento">
          <article class="bento-card bento-card--dark bento-card--wide reveal">
            <div class="bento-copy">
              <p class="bento-kicker">Búsqueda</p>
              <h3>Encuentra la clase exacta.</h3>
              <p>Curso y grado, con clases siempre virtuales. Filtros simples para llegar a lo que necesitas, sin perder tiempo.</p>
            </div>
            <div class="search-demo" aria-hidden="true">
              <div class="search-demo__bar">
                <svg class="icon"><use href="#i-search"/></svg>
                <span>Física, 4.º de secundaria</span>
                <kbd>↵</kbd>
              </div>
              <div class="search-demo__chips"><span>Online</span><span>Esta semana</span><span>Gratis</span></div>
              <div class="search-demo__result">
                <span class="search-demo__dot"></span>
                <div><strong>3 clases encontradas</strong><span>Ordenadas por horario</span></div>
                <svg class="icon"><use href="#i-chevron"/></svg>
              </div>
            </div>
          </article>

          <article class="bento-card reveal" style="--delay:.06s">
            <div class="bento-copy">
              <p class="bento-kicker">Confianza</p>
              <h3>Docentes verificados.</h3>
              <p>Perfiles con experiencia, formación y reseñas de la comunidad.</p>
            </div>
            <div class="verified-demo" aria-hidden="true">
              <div class="avatar-stack avatar-stack--large">
                <span class="avatar avatar--rosa">RQ</span>
                <span class="avatar avatar--luis">LH</span>
                <span class="avatar avatar--maria">MC</span>
                <span class="avatar avatar--ana">AT</span>
              </div>
              <span class="verified-demo__check"><svg class="icon"><use href="#i-shield"/></svg></span>
              <p><strong>100%</strong> perfiles revisados</p>
            </div>
          </article>

          <article class="bento-card reveal" style="--delay:.1s">
            <div class="bento-copy">
              <p class="bento-kicker">Flexibilidad</p>
              <h3>Aprende desde donde estés.</h3>
              <p>Conéctate a sesiones virtuales en vivo y recibe apoyo estés donde estés.</p>
            </div>
            <div class="mode-demo" aria-hidden="true">
              <div class="mode-demo__tile is-active">
                <svg class="icon"><use href="#i-video"/></svg>
                <span>En vivo</span>
                <small>Sesiones virtuales</small>
              </div>
              <div class="mode-demo__tile">
                <svg class="icon"><use href="#i-book"/></svg>
                <span>Recursos</span>
                <small>Para repasar</small>
              </div>
            </div>
          </article>

          <article class="bento-card bento-card--tint bento-card--wide reveal" style="--delay:.14s">
            <div class="bento-copy">
              <p class="bento-kicker">Acceso</p>
              <h3>Siempre gratis. Para siempre.</h3>
              <p>Creemos que el conocimiento se comparte. Sin mensualidades, sin costos ocultos y sin barreras.</p>
            </div>
            <div class="free-demo" aria-hidden="true">
              <span class="free-demo__currency">S/</span>
              <strong>0</strong>
              <span class="free-demo__label">para siempre</span>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- Teachers -->
    <section class="teachers" id="docentes">
      <div class="teachers__glow" aria-hidden="true"></div>
      <div class="container teachers__inner">
        <div class="teachers__copy reveal">
          <p class="eyebrow eyebrow--light">Para docentes y tutores</p>
          <h2 class="teachers__title">Comparte lo que sabes.<br />Abre puertas.</h2>
          <p class="lede lede--light">Yachaykuna es tu espacio para enseñar con propósito. Publica tus sesiones, organiza tu horario y conecta con estudiantes que necesitan tu apoyo.</p>

          <ul class="benefits">
            <li class="benefit">
              <span class="benefit__icon"><svg class="icon" aria-hidden="true"><use href="#i-check"/></svg></span>
              <div><strong>Publica tus horarios</strong><p>Tú decides cuándo y cómo enseñar.</p></div>
            </li>
            <li class="benefit">
              <span class="benefit__icon"><svg class="icon" aria-hidden="true"><use href="#i-check"/></svg></span>
              <div><strong>Llega a más estudiantes</strong><p>Tu perfil aparece en las búsquedas por curso y grado.</p></div>
            </li>
            <li class="benefit">
              <span class="benefit__icon"><svg class="icon" aria-hidden="true"><use href="#i-check"/></svg></span>
              <div><strong>Gestiona tus cupos</strong><p>Recibe reservas y recordatorios sin coordinaciones interminables.</p></div>
            </li>
            <li class="benefit">
              <span class="benefit__icon"><svg class="icon" aria-hidden="true"><use href="#i-check"/></svg></span>
              <div><strong>Construye tu reputación</strong><p>Reseñas y verificación para generar confianza desde el primer día.</p></div>
            </li>
          </ul>

          <div class="teachers__ctas">
            <button class="btn btn--white" type="button" data-open-publish>Publicar mi primera clase</button>
            <a class="link-cta link-cta--light" href="#como-funciona">Cómo funciona
              <svg class="icon icon--chevron" aria-hidden="true"><use href="#i-chevron"/></svg>
            </a>
          </div>
        </div>

        <div class="teachers__visual reveal" style="--delay:.1s">
          <div class="publish-preview">
            <div class="publish-preview__bar">
              <span class="window-dots"><i></i><i></i><i></i></span>
              <span>Nueva clase</span>
              <span class="status-dot" aria-label="Borrador sin publicar"></span>
            </div>
            <div class="publish-preview__body">
              <div class="publish-preview__head">
                <span class="subject-badge subject-badge--math"><svg class="icon" aria-hidden="true"><use href="#i-book"/></svg></span>
                <div><p>Vista previa</p><h3>Álgebra para 4.º</h3></div>
                <span class="draft-pill">Borrador</span>
              </div>

              <div class="preview-fields">
                <div class="preview-field"><span>Curso</span><strong>Álgebra</strong></div>
                <div class="preview-field"><span>Grado</span><strong>4.º de secundaria</strong></div>
                <div class="preview-field"><span>Modalidad</span><strong>Online · Google Meet</strong></div>
                <div class="preview-field"><span>Horario</span><strong>Mar y Jue · 4:30 p. m.</strong></div>
              </div>

              <div class="preview-toggle">
                <span>Cupos disponibles</span>
                <span class="toggle is-on" aria-hidden="true"><i></i></span>
                <strong>8</strong>
              </div>

              <button class="btn btn--brand btn--block" type="button" data-open-publish>Publicar clase</button>
              <p class="preview-note">Se guardará en tu perfil y será visible para toda la comunidad.</p>
            </div>
          </div>

          <div class="float-card float-card--verified">
            <span class="float-badge__icon"><svg class="icon" aria-hidden="true"><use href="#i-shield"/></svg></span>
            <div><strong>Perfil verificado</strong><span>Docente Yachaykuna</span></div>
          </div>

          <div class="float-card float-card--booked">
            <span class="float-badge__icon float-badge__icon--warm"><svg class="icon" aria-hidden="true"><use href="#i-users"/></svg></span>
            <div><strong>3 estudiantes reservaron</strong><span>Álgebra · esta semana</span></div>
          </div>
        </div>
      </div>
    </section>

    <!-- Impact stats -->
    <section class="impact" aria-label="Nuestro impacto">
      <div class="container impact__inner">
        <div class="impact__intro reveal">
          <p class="eyebrow">Impacto</p>
          <p class="impact__statement">Una comunidad que crece en cada distrito.</p>
        </div>
        <div class="stats">
          <div class="stat reveal">
            <span class="stat__num" data-count="{{ $teacherCount }}">{{ number_format($teacherCount) }}</span>
            <p>docentes activos</p>
          </div>
          <div class="stat reveal" style="--delay:.06s">
            <span class="stat__num" data-count="{{ $classCount }}" data-format="locale">{{ number_format($classCount) }}</span>
            <p>clases publicadas</p>
          </div>
          <div class="stat reveal" style="--delay:.12s">
            <span class="stat__num" data-count="{{ $studentCount }}" data-format="locale">{{ number_format($studentCount) }}</span>
            <p>estudiantes conectados</p>
          </div>
          <div class="stat reveal" style="--delay:.18s">
            <span class="stat__num" data-count="{{ $bookingCount }}" data-format="locale">{{ number_format($bookingCount) }}</span>
            <p>cupos reservados</p>
          </div>
        </div>
      </div>
      <p class="impact__note container">Cifras calculadas a partir de las cuentas, clases y reservas activas.</p>
    </section>

    <!-- Community -->
    <section class="section testimonials" id="comunidad">
      <div class="container">
        <div class="section-head section-head--center reveal">
          <p class="eyebrow">Comunidad</p>
          <h2 class="section-title">Voces que nos inspiran.</h2>
          <p class="lede">Estudiantes, familias y docentes que ya forman parte de Yachaykuna.</p>
        </div>

        <div class="quotes">
          <figure class="quote quote--tint reveal">
            <div class="rating-line"><span class="stars" aria-hidden="true">★★★★★</span><span class="sr-only">5 de 5 estrellas</span></div>
            <blockquote>“Encontré refuerzo de física para mi hija en menos de cinco minutos. Y fue gratis. Ahora estudia con más confianza.”</blockquote>
            <figcaption>
              <span class="avatar avatar--elena" aria-hidden="true">EQ</span>
              <div><strong>Elena Quispe</strong><span>Madre de familia · Cusco</span></div>
            </figcaption>
          </figure>

          <figure class="quote quote--dark reveal" style="--delay:.08s">
            <div class="rating-line"><span class="stars" aria-hidden="true">★★★★★</span><span class="sr-only">5 de 5 estrellas</span></div>
            <blockquote>“Publico mis horarios y mis estudiantes reservan solos. Así puedo dedicarme a enseñar y no a coordinar.”</blockquote>
            <figcaption>
              <span class="avatar avatar--luis" aria-hidden="true">LH</span>
              <div><strong>Luis Huamán</strong><span>Docente de Comunicación · Cusco</span></div>
            </figcaption>
          </figure>

          <figure class="quote reveal" style="--delay:.16s">
            <div class="rating-line"><span class="stars" aria-hidden="true">★★★★★</span><span class="sr-only">5 de 5 estrellas</span></div>
            <blockquote>“Por fin entendí cálculo. Las clases son claras y el horario se adapta a mí.”</blockquote>
            <figcaption>
              <span class="avatar avatar--andrea" aria-hidden="true">AM</span>
              <div><strong>Andrea Mamani</strong><span>5.º de secundaria · San Sebastián</span></div>
            </figcaption>
          </figure>
        </div>
      </div>
    </section>

    <!-- FAQ -->
    <section class="section faq-section" id="faq">
      <div class="container faq">
        <div class="section-head section-head--center reveal">
          <p class="eyebrow">Preguntas frecuentes</p>
          <h2 class="section-title">Todo claro antes<br />de empezar.</h2>
        </div>

        <div class="faq__list">
          <div class="faq__item">
            <h3 class="faq__heading">
              <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a1">
                ¿Todas las clases son realmente gratuitas?
                <svg class="icon faq__icon" aria-hidden="true"><use href="#i-plus"/></svg>
              </button>
            </h3>
            <div class="faq__a" id="faq-a1"><div class="faq__a-inner"><p>Sí. Yachaykuna nace para conectar docentes y estudiantes sin costo para los estudiantes. No hay mensualidades, comisiones ni pagos ocultos.</p></div></div>
          </div>

          <div class="faq__item">
            <h3 class="faq__heading">
              <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a2">
                ¿Cómo reservo una clase?
                <svg class="icon faq__icon" aria-hidden="true"><use href="#i-plus"/></svg>
              </button>
            </h3>
            <div class="faq__a" id="faq-a2"><div class="faq__a-inner"><p>Explora las clases, filtra por curso o grado y pulsa «Reservar». Completa tu nombre y correo para confirmar tu cupo virtual.</p></div></div>
          </div>

          <div class="faq__item">
            <h3 class="faq__heading">
              <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a3">
                ¿Cómo me conecto a las clases virtuales?
                <svg class="icon faq__icon" aria-hidden="true"><use href="#i-plus"/></svg>
              </button>
            </h3>
            <div class="faq__a" id="faq-a3"><div class="faq__a-inner"><p>Todas las clases son virtuales. Al reservar tu cupo, recibirás por correo el enlace de acceso y las indicaciones para conectarte a la sesión.</p></div></div>
          </div>

          <div class="faq__item">
            <h3 class="faq__heading">
              <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a4">
                ¿Qué necesito para publicar clases como docente?
                <svg class="icon faq__icon" aria-hidden="true"><use href="#i-plus"/></svg>
              </button>
            </h3>
            <div class="faq__a" id="faq-a4"><div class="faq__a-inner"><p>Solo crea tu perfil, cuéntanos qué enseñas y publica tus horarios. Nuestro equipo revisa la información para mantener la calidad de la comunidad.</p></div></div>
          </div>

          <div class="faq__item">
            <h3 class="faq__heading">
              <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a5">
                ¿Cómo se verifican los docentes?
                <svg class="icon faq__icon" aria-hidden="true"><use href="#i-plus"/></svg>
              </button>
            </h3>
            <div class="faq__a" id="faq-a5"><div class="faq__a-inner"><p>Los docentes completan su perfil con sus datos y experiencia. Un administrador puede revisar el perfil y marcarlo como verificado; la revisión de documentos debe realizarse manualmente.</p></div></div>
          </div>

          <div class="faq__item">
            <h3 class="faq__heading">
              <button class="faq__q" type="button" aria-expanded="false" aria-controls="faq-a6">
                ¿Puedo cancelar o reprogramar una clase?
                <svg class="icon faq__icon" aria-hidden="true"><use href="#i-plus"/></svg>
              </button>
            </h3>
            <div class="faq__a" id="faq-a6"><div class="faq__a-inner"><p>Sí. Puedes cancelar tu reserva y elegir otro horario disponible. Te recomendamos avisar con anticipación para liberar el cupo para otro estudiante.</p></div></div>
          </div>
        </div>

        <p class="faq__more">¿Tienes otra pregunta? <button type="button" class="link-button" data-toast="El canal de contacto estará disponible próximamente.">Escríbenos</button></p>
      </div>
    </section>

    <!-- Newsletter CTA -->
    <section class="cta-section">
      <div class="container">
        <div class="cta reveal">
          <span class="cta__glow" aria-hidden="true"></span>
          <span class="cta__pattern" aria-hidden="true"></span>
          <div class="cta__copy">
            <p class="eyebrow eyebrow--light">Comunidad Yachaykuna</p>
            <h2>El conocimiento crece cuando se comparte.</h2>
            <p>Recibe cada semana nuevas clases gratuitas, docentes destacados y recursos para aprender mejor.</p>
          </div>
          <div class="cta__form">
            <form class="signup" id="signupForm" method="POST" action="{{ route('newsletter.store') }}">
              @csrf
              <label class="sr-only" for="email">Correo electrónico</label>
              <div class="signup__row">
                <input class="signup__input" id="email" name="email" type="email" placeholder="tu@correo.com" autocomplete="email" aria-describedby="signupMsg" required />
                <button class="btn btn--white" type="submit">Suscribirme</button>
              </div>
              <p class="signup__msg" id="signupMsg" role="status" aria-live="polite">@error('email', 'newsletter'){{ $message }}@enderror</p>
            </form>
            <p class="cta__note">Sin spam. Solo aprendizaje.</p>
            <div class="cta__links">
              <a href="#explorar">Explorar clases</a>
              <button type="button" data-open-publish>Publicar una clase</button>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container">
      <div class="footer__top">
        <div class="footer__brand">
          <a class="brand brand--footer" href="#main" aria-label="Yachaykuna Cusco — inicio">
            <svg class="brand__mark" viewBox="0 0 32 32" aria-hidden="true">
              <defs>
                <linearGradient id="brandGradFooter" x1="0" y1="0" x2="1" y2="1">
                  <stop offset="0" stop-color="#0a7a68" />
                  <stop offset="1" stop-color="#c97a35" />
                </linearGradient>
              </defs>
              <rect width="32" height="32" rx="9" fill="url(#brandGradFooter)" />
              <path d="M16 5.5 18.6 13.4 26.5 16l-7.9 2.6L16 26.5l-2.6-7.9L5.5 16l7.9-2.6L16 5.5Z" fill="#fff" />
              <circle cx="16" cy="16" r="1.7" fill="#0a5f52" />
            </svg>
            <span class="brand__name">Yachaykuna</span>
            <span class="brand__place">Cusco</span>
          </a>
          <p>Saberes que se comparten.</p>
        </div>
      <p class="footer__note">Yachaykuna Cusco conecta a estudiantes con docentes para reforzamiento virtual gratuito. Los testimonios y la vista previa del aula son ejemplos ilustrativos. «Yachaykuna» significa «saberes» en quechua.</p>
      </div>

      <div class="footer__cols">
        <div class="footer__col">
          <h3>Explorar</h3>
          <a href="#explorar">Matemática</a>
          <a href="#explorar">Comunicación</a>
          <a href="#explorar">Inglés</a>
          <a href="#explorar">Física</a>
          <a href="#explorar">Todas las clases</a>
        </div>
        <div class="footer__col">
          <h3>Docentes</h3>
          <button type="button" data-open-publish>Publicar una clase</button>
          <a href="#como-funciona">Cómo funciona</a>
          <a href="#docentes">Perfil verificado</a>
          <a href="#comunidad">Comunidad</a>
        </div>
        <div class="footer__col">
          <h3>Yachaykuna</h3>
          <a href="#main">Nuestra misión</a>
          <a href="#beneficios">Impacto</a>
          <a href="#comunidad">Alianzas</a>
          <button type="button" data-toast="El canal de contacto estará disponible próximamente.">Contacto</button>
        </div>
        <div class="footer__col">
          <h3>Ayuda</h3>
          <a href="#faq">Preguntas frecuentes</a>
          <button type="button" data-toast="La información legal estará disponible próximamente.">Privacidad</button>
          <button type="button" data-toast="La información legal estará disponible próximamente.">Términos de uso</button>
          <button type="button" data-toast="El soporte estará disponible próximamente.">Soporte</button>
        </div>
      </div>

      <div class="footer__bottom">
        <p>© {{ now()->year }} Yachaykuna Cusco.</p>
        <div class="footer__legal">
          <a href="#main">Privacidad</a>
          <a href="#main">Términos</a>
          <a href="#main">Accesibilidad</a>
        </div>
        <p class="footer__locale">
          <svg class="icon" aria-hidden="true"><use href="#i-globe"/></svg>
          Español (Perú)
        </p>
      </div>
    </div>
  </footer>

  <!-- Account dialog -->
  <dialog class="modal modal--wide auth-modal" id="authDialog" aria-labelledby="authTitle" data-auto-open="{{ $openAuth || $errors->hasAny(['email','password','name','role','teacher_statement','evidences','evidences.0.type','evidences.0.file','evidences.1.type','evidences.1.file','evidences.2.type','evidences.2.file','evidences.3.type','evidences.3.file','evidences.4.type','evidences.4.file']) ? 'true' : 'false' }}" data-auto-tab="{{ $openAuth === 'register' || old('role') || $errors->has('name') || $errors->has('role') || $errors->has('teacher_statement') || $errors->has('evidences') ? 'register' : 'login' }}">
    <div class="modal__panel">
      <div class="modal__head">
        <div>
          <p class="modal__eyebrow">Tu espacio de aprendizaje</p>
          <h2 id="authTitle">Bienvenido a Yachaykuna</h2>
        </div>
        <button class="modal__close" type="button" data-close-auth aria-label="Cerrar"><span aria-hidden="true">×</span></button>
      </div>
      <p class="modal__intro">Ingresa a tu aula o crea una cuenta gratuita para comenzar.</p>

      <div class="auth-tabs" role="tablist" aria-label="Acceso a la cuenta">
        <button class="auth-tab is-active" id="authTabLogin" type="button" role="tab" aria-selected="true" aria-controls="authPanelLogin">Ingresar</button>
        <button class="auth-tab" id="authTabRegister" type="button" role="tab" aria-selected="false" aria-controls="authPanelRegister">Crear cuenta</button>
      </div>

      <section class="auth-panel" id="authPanelLogin" role="tabpanel" aria-labelledby="authTabLogin">
        <form class="modal__form" id="loginForm" method="POST" action="{{ route('login.store') }}" novalidate>
          @csrf
          <label class="field auth-field">
            <span>Correo electrónico</span>
            <input id="loginEmail" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="tu@correo.com" required />
          </label>
          <label class="field auth-field">
            <span>Contraseña</span>
            <input id="loginPassword" name="password" type="password" autocomplete="current-password" placeholder="Tu contraseña" required />
          </label>
          @error('email') <p class="form-error" role="alert">{{ $message }}</p> @enderror
          @error('password') <p class="form-error" role="alert">{{ $message }}</p> @enderror
          <button class="btn btn--brand btn--block auth-submit" type="submit">Ingresar a mi aula</button>
          <p class="auth-switch">¿Aún no tienes cuenta? <button type="button" data-auth-tab="register">Regístrate gratis</button></p>
        </form>
      </section>

      <section class="auth-panel" id="authPanelRegister" role="tabpanel" aria-labelledby="authTabRegister" hidden>
        <form class="modal__form" id="registerForm" method="POST" action="{{ route('register.store') }}" enctype="multipart/form-data" novalidate>
          @csrf
          <label class="field auth-field">
            <span>Nombre completo</span>
            <input id="registerName" name="name" type="text" value="{{ old('name') }}" autocomplete="name" placeholder="Tu nombre" required />
          </label>
          <label class="field auth-field">
            <span>Correo electrónico</span>
            <input id="registerEmail" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="tu@correo.com" required />
          </label>
          <div class="form-grid auth-field">
            <label class="field">
              <span>Contraseña (mín. 8 caracteres)</span>
              <input id="registerPassword" name="password" type="password" autocomplete="new-password" minlength="8" placeholder="Crea una contraseña" required />
            </label>
            <label class="field">
              <span>Repite la contraseña</span>
              <input id="registerPasswordConfirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" placeholder="Confirma tu contraseña" required />
            </label>
          </div>
          <div class="form-grid auth-field">
            <label class="field">
              <span>Quiero participar como</span>
              <select id="registerRole" name="role" required>
                <option value="student" @selected(old('role', request('acceso') === 'register' ? 'teacher' : 'student') === 'student')>Estudiante</option>
                <option value="teacher" @selected(old('role', request('acceso') === 'register' ? 'teacher' : 'student') === 'teacher')>Docente o tutor</option>
              </select>
            </label>
          </div>
          <div class="teacher-evidence-fields" data-teacher-evidence-fields @if(old('role', request('acceso') === 'register' ? 'teacher' : 'student') !== 'teacher') hidden @endif>
            <p class="teacher-evidence-fields__title">Evidencias para aprobación docente <span>Adjunta cada documento por separado y selecciona su tipo. Puedes agregar hasta 5 pruebas.</span></p>
            <div class="teacher-evidence-list" data-evidence-list>
              <div class="teacher-evidence-item" data-evidence-row>
                <label class="field"><span>Tipo de evidencia</span><select name="evidences[0][type]" data-teacher-required required><option value="">Selecciona el documento</option><option value="dni_anverso">DNI · anverso (imagen)</option><option value="dni_reverso">DNI · reverso (imagen)</option><option value="titulo">Título o grado académico</option><option value="constancia">Constancia de trabajo o estudios</option><option value="experiencia">Evidencia de experiencia docente</option><option value="otro">Otro documento</option></select></label>
                <label class="field"><span>Archivo</span><input type="file" name="evidences[0][file]" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" data-teacher-required required /></label>
                <button class="evidence-remove" type="button" data-remove-evidence aria-label="Quitar esta evidencia" disabled>×</button>
              </div>
            </div>
            <button class="evidence-add" type="button" data-add-evidence>+ Agregar otra evidencia</button>
            <template id="teacherEvidenceTemplate">
              <div class="teacher-evidence-item" data-evidence-row>
                <label class="field"><span>Tipo de evidencia</span><select data-evidence-type data-teacher-required required><option value="">Selecciona el documento</option><option value="dni_anverso">DNI · anverso (imagen)</option><option value="dni_reverso">DNI · reverso (imagen)</option><option value="titulo">Título o grado académico</option><option value="constancia">Constancia de trabajo o estudios</option><option value="experiencia">Evidencia de experiencia docente</option><option value="otro">Otro documento</option></select></label>
                <label class="field"><span>Archivo</span><input type="file" data-evidence-file accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" data-teacher-required required /></label>
                <button class="evidence-remove" type="button" data-remove-evidence aria-label="Quitar esta evidencia">×</button>
              </div>
            </template>
            <label class="field"><span>Cuéntanos sobre tu experiencia docente</span><textarea name="teacher_statement" rows="3" maxlength="1500" placeholder="Experiencia, formación o materias que enseñas" data-teacher-required>{{ old('teacher_statement') }}</textarea></label>
            <p class="evidence-privacy"><svg class="icon" aria-hidden="true"><use href="#i-shield"/></svg>PDF/JPG/PNG · máximo 1.5 MB por archivo. Los documentos se guardan en un espacio privado y solo los administradores pueden revisarlos.</p>
            @error('evidences')<p class="form-error">{{ $message }}</p>@enderror
            @foreach($errors->get('evidences.*') as $messages)@foreach($messages as $message)<p class="form-error">{{ $message }}</p>@endforeach @endforeach
            @error('teacher_statement')<p class="form-error">{{ $message }}</p>@enderror
          </div>
          <p class="auth-disclaimer"><svg class="icon" aria-hidden="true"><use href="#i-shield"/></svg> Tus credenciales se protegen y se administran desde el servidor de Yachaykuna.</p>
          @error('name') <p class="form-error" role="alert">{{ $message }}</p> @enderror
          @error('email') <p class="form-error" role="alert">{{ $message }}</p> @enderror
          @error('password') <p class="form-error" role="alert">{{ $message }}</p> @enderror
          @error('role') <p class="form-error" role="alert">{{ $message }}</p> @enderror
          <button class="btn btn--brand btn--block auth-submit" type="submit">Crear mi cuenta</button>
          <p class="auth-switch">¿Ya estás registrado? <button type="button" data-auth-tab="login">Inicia sesión</button></p>
        </form>
      </section>
    </div>
  </dialog>

  <!-- Class booking -->
  <dialog class="modal" id="bookingDialog" aria-labelledby="bookingTitle">
    <div class="modal__panel">
      <div class="modal__head">
        <div><p class="modal__eyebrow">Reservar clase virtual</p><h2 id="bookingTitle">Confirma tu cupo</h2></div>
        <button class="modal__close" type="button" data-close-dialog aria-label="Cerrar"><span aria-hidden="true">×</span></button>
      </div>
      <div class="booking-summary">
        <span class="subject-badge subject-badge--book" id="bookingIcon" aria-hidden="true"><svg class="icon"><use href="#i-book"/></svg></span>
        <div><h3 id="bookingClass">Clase</h3><p id="bookingMeta">Docente · Horario</p></div>
      </div>
      @guest
        <p class="modal__intro">Inicia sesión o crea una cuenta de estudiante para reservar tu cupo gratuito.</p>
        <button class="btn btn--brand btn--block" type="button" data-open-auth="login">Ingresar o crear cuenta</button>
      @else
        @if (auth()->user()->isStudent())
          <form class="modal__form" id="bookingForm" method="POST" action="{{ route('home') }}">
            @csrf
            <input type="hidden" name="study_class_id" id="bookingClassId" />
            <p class="form-hint">Reservarás como {{ auth()->user()->name }}. El enlace virtual aparecerá en tu aula.</p>
            <p class="form-error" id="bookingError" role="alert" hidden></p>
            <div class="modal__actions"><button class="btn btn--gray" type="button" data-close-dialog>Cancelar</button><button class="btn btn--brand" type="submit">Confirmar reserva</button></div>
          </form>
          <div class="modal__success" id="bookingSuccess" hidden>
            <span class="success-icon" aria-hidden="true"><svg class="icon"><use href="#i-check"/></svg></span>
            <h3>¡Tu cupo está reservado!</h3><p id="bookingSuccessText">La clase ya está en tu calendario.</p>
            <a class="btn btn--brand btn--block" href="{{ route('dashboard', ['vista' => 'calendar']) }}">Ver mi calendario</a>
          </div>
        @else
          <p class="modal__intro">Las reservas son para estudiantes. Puedes ver tus clases y horarios en el aula docente.</p>
          <a class="btn btn--brand btn--block" href="{{ route('dashboard') }}">Ir a mi aula</a>
        @endif
      @endguest
    </div>
  </dialog>

  <!-- Teacher class publication -->
  <dialog class="modal modal--wide" id="publishDialog" aria-labelledby="publishTitle" data-auto-open="{{ $errors->hasAny(['title','subject','grade','description','starts_at','duration_minutes','meeting_url','capacity']) ? 'true' : 'false' }}">
    <div class="modal__panel">
      <div class="modal__head">
        <div><p class="modal__eyebrow">Para docentes y tutores</p><h2 id="publishTitle">Publica una clase virtual</h2></div>
        <button class="modal__close" type="button" data-close-dialog aria-label="Cerrar"><span aria-hidden="true">×</span></button>
      </div>
      @guest
        <p class="modal__intro">Crea una cuenta de docente para publicar tus horarios y compartir el enlace seguro de tu clase.</p>
        <button class="btn btn--brand btn--block" type="button" data-open-auth="register" data-register-role="teacher">Crear cuenta docente</button>
        <p class="auth-switch">¿Ya tienes cuenta? <button type="button" data-open-auth="login">Inicia sesión</button></p>
      @else
        @if (auth()->user()->isTeacher())
          @if (auth()->user()->is_verified)
          <p class="modal__intro">Publica el curso, horario y enlace virtual. Los estudiantes podrán reservar un cupo.</p>
          <form class="modal__form" id="publishForm" method="POST" action="{{ route('classes.store') }}">
            @csrf
            <label class="field auth-field"><span>Título de la clase</span><input name="title" value="{{ old('title') }}" maxlength="120" placeholder="Ej. Álgebra desde cero" required /></label>
            @error('title')<p class="form-error" role="alert">{{ $message }}</p>@enderror
            <div class="form-grid auth-field">
              <label class="field"><span>Curso</span><select name="subject" required><option value="">Elige un curso</option>@foreach (['Matemática','Comunicación','Inglés','Física','Química','Historia','Biología','Otro'] as $subject)<option value="{{ $subject }}" @selected(old('subject') === $subject)>{{ $subject }}</option>@endforeach</select></label>
              <label class="field"><span>Grado</span><select name="grade" required><option value="">Elige un grado</option>@foreach (['1'=>'1.º de secundaria','2'=>'2.º de secundaria','3'=>'3.º de secundaria','4'=>'4.º de secundaria','5'=>'5.º de secundaria','Primaria'=>'Primaria','Preuniversitario'=>'Preuniversitario'] as $value=>$label)<option value="{{ $value }}" @selected(old('grade') === (string) $value)>{{ $label }}</option>@endforeach</select></label>
            </div>
            <label class="field auth-field"><span>Descripción (opcional)</span><textarea name="description" rows="3" maxlength="3000" placeholder="¿Qué aprenderán en esta sesión?">{{ old('description') }}</textarea></label>
            <div class="form-grid auth-field">
              <label class="field"><span>Fecha y hora</span><input type="datetime-local" name="starts_at" value="{{ old('starts_at') }}" required /></label>
              <label class="field"><span>Duración en minutos</span><input type="number" name="duration_minutes" min="30" max="180" value="{{ old('duration_minutes', 60) }}" required /></label>
            </div>
            <div class="form-grid auth-field">
              <label class="field"><span>Enlace de la clase (HTTPS)</span><input type="url" name="meeting_url" value="{{ old('meeting_url') }}" placeholder="https://meet.google.com/..." required /></label>
              <label class="field"><span>Cupos disponibles</span><input type="number" name="capacity" min="1" max="60" value="{{ old('capacity', 10) }}" required /></label>
            </div>
            @foreach (['subject','grade','description','starts_at','duration_minutes','meeting_url','capacity'] as $field)@error($field)<p class="form-error" role="alert">{{ $message }}</p>@enderror @endforeach
            <p class="online-form-note"><span>Modalidad</span><strong>Virtual · 100% online</strong></p>
            <div class="modal__actions"><button class="btn btn--gray" type="button" data-close-dialog>Cancelar</button><button class="btn btn--brand" type="submit">Publicar clase</button></div>
          </form>
          @else
            <p class="auth-disclaimer"><svg class="icon" aria-hidden="true"><use href="#i-shield"/></svg>Tu perfil está pendiente de revisión. Un administrador debe verificarlo antes de que publiques clases.</p>
          @endif
        @elseif (auth()->user()->isAdmin())
          <p class="modal__intro">La administración puede revisar y moderar las clases desde su panel.</p>
          <a class="btn btn--brand btn--block" href="{{ route('admin.dashboard') }}">Abrir panel de administración</a>
        @else
          <p class="modal__intro">Publicar clases es una función para docentes. Tu cuenta de estudiante puede reservar y organizar clases virtuales.</p>
          <a class="btn btn--brand btn--block" href="{{ route('dashboard') }}">Ir a mi aula</a>
        @endif
      @endguest
    </div>
  </dialog>

  <div class="toast" id="toast" role="status" aria-live="polite"></div>

  <script src="{{ asset('js/flash.js') }}?v={{ filemtime(public_path('js/flash.js')) }}" defer></script>
  <script src="{{ asset('js/main.js') }}?v={{ filemtime(public_path('js/main.js')) }}" defer></script>
</body>
</html>
