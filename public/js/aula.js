/* Yachaykuna authenticated workspace. All personal records are persisted by Laravel. */
(() => {
  "use strict";

  const body = document.body;
  const toast = document.getElementById("aulaToast");
  let toastTimer;
  function showToast(message) {
    if (!toast) return;
    toast.textContent = message;
    toast.classList.add("is-visible");
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(() => toast.classList.remove("is-visible"), 2800);
  }

  /* Workspace navigation */
  const panels = Array.from(document.querySelectorAll("[data-view-panel]"));
  const navButtons = Array.from(document.querySelectorAll("[data-view]"));
  function setView(name) {
    panels.forEach((panel) => { panel.hidden = panel.dataset.viewPanel !== name; });
    navButtons.forEach((button) => {
      const active = button.dataset.view === name;
      button.classList.toggle("is-active", active);
      button.setAttribute("aria-current", active ? "page" : "false");
    });
    history.replaceState(null, "", `#${name}`);
  }
  navButtons.forEach((button) => button.addEventListener("click", () => setView(button.dataset.view)));
  document.querySelectorAll("[data-view-link]").forEach((button) => button.addEventListener("click", () => setView(button.dataset.viewLink)));
  setView(body.dataset.initialView || "overview");

  /* Teacher re-submission can attach several independently typed evidence files. */
  const evidenceList = document.querySelector("[data-evidence-list]");
  const evidenceTemplate = document.getElementById("teacherEvidenceTemplate");
  const evidenceAdd = document.querySelector("[data-add-evidence]");
  function updateEvidenceRows() {
    if (!evidenceList) return;
    const rows = Array.from(evidenceList.querySelectorAll("[data-evidence-row]"));
    rows.forEach((row, index) => {
      const type = row.querySelector("select");
      const file = row.querySelector('input[type="file"]');
      if (type) type.name = `evidences[${index}][type]`;
      if (file) file.name = `evidences[${index}][file]`;
      const remove = row.querySelector("[data-remove-evidence]");
      if (remove) remove.disabled = rows.length <= 1;
    });
    if (evidenceAdd) evidenceAdd.disabled = rows.length >= 5;
  }
  evidenceAdd?.addEventListener("click", () => {
    if (!evidenceList || !evidenceTemplate || evidenceList.querySelectorAll("[data-evidence-row]").length >= 5) return;
    evidenceList.append(evidenceTemplate.content.firstElementChild.cloneNode(true));
    updateEvidenceRows();
    Array.from(evidenceList.querySelectorAll("[data-evidence-row]")).at(-1)?.querySelector("select")?.focus();
  });
  evidenceList?.addEventListener("click", (event) => {
    const remove = event.target.closest("[data-remove-evidence]");
    if (!remove || evidenceList.querySelectorAll("[data-evidence-row]").length <= 1) return;
    remove.closest("[data-evidence-row]")?.remove();
    updateEvidenceRows();
  });
  updateEvidenceRows();

  /* Let learners review several task changes, then apply them together. */
  document.querySelectorAll("[data-task-group]").forEach((group) => {
    const forms = Array.from(group.querySelectorAll("[data-task-form]"));
    const parent = group.parentElement;
    const applyButton = parent?.querySelector("[data-apply-tasks]");
    const progressLabel = parent?.querySelector("[data-task-progress-label]");
    const progressBar = parent?.querySelector("[data-task-progress-bar]");
    const status = parent?.querySelector("[data-task-status]");

    forms.forEach((form) => {
      const checkbox = form.querySelector("[data-task-complete]");
      form.dataset.savedState = checkbox?.checked ? "1" : "0";
      form.dataset.needsCleanup = checkbox?.checked ? "1" : "0";
      checkbox?.addEventListener("change", () => {
        const value = form.querySelector("[data-task-value]");
        if (value) value.value = checkbox.checked ? "1" : "0";
        renderTaskChanges();
      });
    });

    function renderTaskChanges() {
      const completed = forms.filter((form) => form.querySelector("[data-task-complete]")?.checked).length;
      const dirty = forms.some((form) => form.dataset.needsCleanup === "1" || (form.querySelector("[data-task-complete]")?.checked ? "1" : "0") !== form.dataset.savedState);
      if (progressLabel) progressLabel.textContent = dirty
        ? `${completed} de ${forms.length} seleccionadas · sin guardar`
        : `${completed} de ${forms.length} completadas`;
      if (progressBar) progressBar.style.width = `${forms.length ? (completed / forms.length) * 100 : 0}%`;
      if (applyButton) applyButton.disabled = !dirty;
      if (status) status.textContent = dirty ? "Hay cambios pendientes de aplicar." : "Sin cambios pendientes.";
      const empty = group.querySelector("[data-task-empty]");
      if (empty) empty.hidden = forms.length > 0;
    }

    applyButton?.addEventListener("click", async () => {
      if (!forms.length || applyButton.disabled) return;
      const tasks = forms.map((form) => ({
        id: Number(form.dataset.taskId),
        completed: Boolean(form.querySelector("[data-task-complete]")?.checked)
      }));
      applyButton.disabled = true;
      applyButton.textContent = "Aplicando…";
      if (status) status.textContent = "Guardando tus cambios…";

      try {
        const response = await fetch(applyButton.dataset.endpoint, {
          method: "PUT",
          headers: {
            "Accept": "application/json",
            "Content-Type": "application/json",
            "X-Requested-With": "XMLHttpRequest",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')?.content || ""
          },
          body: JSON.stringify({ tasks }),
          credentials: "same-origin"
        });
        const result = await response.json().catch(() => ({}));
        if (!response.ok) throw new Error(result.message || "No se pudieron guardar las tareas.");

        const completedForms = forms.filter((form) => form.querySelector("[data-task-complete]")?.checked);
        completedForms.forEach((form) => {
          const index = forms.indexOf(form);
          form.remove();
          if (index !== -1) forms.splice(index, 1);
        });
        forms.forEach((form) => {
          const checkbox = form.querySelector("[data-task-complete]");
          form.dataset.savedState = checkbox?.checked ? "1" : "0";
          form.dataset.needsCleanup = "0";
        });
        document.querySelectorAll("[data-task-pending-stat]").forEach((node) => {
          node.textContent = String(result.remaining ?? forms.length);
        });
        renderTaskChanges();
        if (status) status.textContent = result.message || "Cambios guardados.";
        showToast(result.message || "Tus pendientes se actualizaron.");
      } catch (error) {
        if (status) status.textContent = error.message || "No se pudieron guardar los cambios.";
        applyButton.disabled = false;
      } finally {
        applyButton.textContent = "Aplicar cambios";
      }
    });

    renderTaskChanges();
  });

  /* Debounced, authenticated note autosave. */
  const notesForm = document.querySelector("[data-notes-form]");
  const notes = document.querySelector("[data-notes]");
  const noteCount = document.querySelector("[data-notes-count]");
  const noteStatus = document.querySelector("[data-notes-status]");
  let noteTimer;
  notes?.addEventListener("input", () => {
    if (noteCount) noteCount.textContent = String(notes.value.length);
    if (noteStatus) noteStatus.textContent = "Guardando…";
    window.clearTimeout(noteTimer);
    noteTimer = window.setTimeout(async () => {
      if (!notesForm) return;
      try {
        const response = await fetch(notesForm.action, {
          method: "POST",
          headers: {
            "Accept": "application/json",
            "X-Requested-With": "XMLHttpRequest",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')?.content || ""
          },
          body: new FormData(notesForm),
          credentials: "same-origin"
        });
        if (!response.ok) throw new Error("No se pudieron guardar las notas.");
        if (noteStatus) noteStatus.textContent = "Guardado en tu cuenta";
      } catch {
        if (noteStatus) noteStatus.textContent = "Error al guardar; vuelve a intentarlo.";
      }
    }, 700);
  });

  /* Monthly calendar from the logged-in user's classes and events. */
  const calendarGrid = document.querySelector("[data-calendar-grid]");
  const monthLabel = document.querySelector("[data-month-label]");
  const agendaDate = document.querySelector("[data-agenda-date]");
  const agendaList = document.querySelector("[data-agenda-list]");
  const agendaEmpty = document.querySelector("[data-agenda-empty]");
  const events = Array.isArray(window.YachaykunaCalendar) ? window.YachaykunaCalendar : [];
  const today = new Date();
  today.setHours(0, 0, 0, 0);
  const isoDay = (date) => `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, "0")}-${String(date.getDate()).padStart(2, "0")}`;
  const toDate = (value) => {
    const parsed = new Date(value);
    return Number.isNaN(parsed.getTime()) ? null : parsed;
  };
  const dayEvents = (date) => events.filter((item) => {
    const start = toDate(item.starts_at);
    return start && isoDay(start) === date;
  }).sort((a, b) => String(a.starts_at).localeCompare(String(b.starts_at)));
  let month = new Date(today.getFullYear(), today.getMonth(), 1);
  let selectedDay = isoDay(today);

  const text = (tag, className, value) => {
    const node = document.createElement(tag);
    if (className) node.className = className;
    if (value !== undefined) node.textContent = value;
    return node;
  };
  const formatDay = (value, options) => new Intl.DateTimeFormat("es-PE", options).format(new Date(`${value}T12:00:00`));
  const formatTime = (value) => {
    const date = toDate(value);
    return date ? new Intl.DateTimeFormat("es-PE", { hour: "numeric", minute: "2-digit" }).format(date) : "";
  };

  function renderAgenda() {
    if (agendaDate) {
      agendaDate.textContent = formatDay(selectedDay, { weekday: "long", day: "numeric", month: "long" });
    }
    if (!agendaList) return;
    agendaList.replaceChildren();
    const selected = dayEvents(selectedDay);
    if (agendaEmpty) agendaEmpty.hidden = selected.length > 0;

    selected.forEach((item) => {
      const card = text("article", `agenda-event${item.kind === "study" ? " agenda-event--study" : ""}`);
      card.append(text("span", "agenda-event__time", formatTime(item.starts_at)));
      card.append(text("h3", "", item.title));
      const details = text("p", "", `${item.subject || "Estudio personal"} · Online`);
      card.append(details);
      if (item.url) {
        const link = text("a", "agenda-event__link", "Abrir videollamada");
        link.href = item.url;
        link.target = "_blank";
        link.rel = "noopener noreferrer";
        card.append(link);
      }
      if (item.delete_url) {
        const removeForm = document.createElement("form");
        removeForm.method = "POST";
        removeForm.action = item.delete_url;
        const token = document.createElement("input");
        token.type = "hidden";
        token.name = "_token";
        token.value = document.querySelector('meta[name="csrf-token"]')?.content || "";
        const method = document.createElement("input");
        method.type = "hidden";
        method.name = "_method";
        method.value = "DELETE";
        const remove = text("button", "agenda-event__remove", "Eliminar");
        remove.type = "submit";
        removeForm.append(token, method, remove);
        card.append(removeForm);
      }
      agendaList.append(card);
    });
  }

  function renderCalendar() {
    if (!calendarGrid) return;
    if (monthLabel) monthLabel.textContent = new Intl.DateTimeFormat("es-PE", { month: "long", year: "numeric" }).format(month);
    calendarGrid.replaceChildren();
    const first = new Date(month.getFullYear(), month.getMonth(), 1);
    const offset = (first.getDay() + 6) % 7;
    const gridStart = new Date(first);
    gridStart.setDate(1 - offset);

    for (let index = 0; index < 42; index += 1) {
      const date = new Date(gridStart);
      date.setDate(gridStart.getDate() + index);
      const iso = isoDay(date);
      const inside = date.getMonth() === month.getMonth();
      const items = dayEvents(iso);
      const button = text("button", "calendar-day");
      button.type = "button";
      button.classList.toggle("is-outside", !inside);
      button.classList.toggle("is-today", iso === isoDay(today));
      button.classList.toggle("is-selected", iso === selectedDay);
      button.dataset.date = iso;
      button.setAttribute("aria-pressed", String(iso === selectedDay));
      button.setAttribute("aria-label", `${formatDay(iso, { weekday: "long", day: "numeric", month: "long" })}${items.length ? `, ${items.length} actividad${items.length === 1 ? "" : "es"}` : ""}`);
      button.append(text("span", "calendar-day__number", String(date.getDate())));
      const dots = text("span", "calendar-day__dots");
      dots.setAttribute("aria-hidden", "true");
      items.slice(0, 3).forEach((item) => dots.append(text("i", item.kind === "study" ? "is-study" : "")));
      button.append(dots);
      button.addEventListener("click", () => {
        selectedDay = iso;
        if (!inside) month = new Date(date.getFullYear(), date.getMonth(), 1);
        renderCalendar();
        renderAgenda();
      });
      calendarGrid.append(button);
    }
    renderAgenda();
  }

  document.querySelector("[data-month-prev]")?.addEventListener("click", () => {
    month = new Date(month.getFullYear(), month.getMonth() - 1, 1);
    renderCalendar();
  });
  document.querySelector("[data-month-next]")?.addEventListener("click", () => {
    month = new Date(month.getFullYear(), month.getMonth() + 1, 1);
    renderCalendar();
  });
  document.querySelector("[data-month-today]")?.addEventListener("click", () => {
    month = new Date(today.getFullYear(), today.getMonth(), 1);
    selectedDay = isoDay(today);
    renderCalendar();
  });
  renderCalendar();

  const eventToggle = document.querySelector("[data-toggle-event-form]");
  const eventForm = document.querySelector("[data-event-form]");
  eventToggle?.addEventListener("click", () => {
    if (!eventForm) return;
    eventForm.hidden = !eventForm.hidden;
    if (!eventForm.hidden) eventForm.querySelector("input")?.focus();
  });

  /* Resource library filters. */
  const resourceSearch = document.querySelector("[data-resource-search]");
  const resourceCards = Array.from(document.querySelectorAll(".resource-card[data-category]"));
  const resourceEmpty = document.querySelector("[data-resource-empty]");
  let category = "all";
  const normalize = (value) => String(value || "").normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase().trim();
  function filterResources() {
    const query = normalize(resourceSearch?.value);
    let visible = 0;
    resourceCards.forEach((card) => {
      const show = (category === "all" || card.dataset.category === category)
        && (!query || normalize(`${card.dataset.search} ${card.textContent}`).includes(query));
      card.hidden = !show;
      if (show) visible += 1;
    });
    if (resourceEmpty) resourceEmpty.hidden = visible > 0;
  }
  document.querySelectorAll("[data-resource-filter]").forEach((button) => button.addEventListener("click", () => {
    category = button.dataset.resourceFilter;
    document.querySelectorAll("[data-resource-filter]").forEach((other) => {
      const active = other === button;
      other.classList.toggle("is-active", active);
      other.setAttribute("aria-pressed", String(active));
    });
    filterResources();
  }));
  resourceSearch?.addEventListener("input", filterResources);
  document.querySelectorAll("[data-resource-content]").forEach((button) => button.addEventListener("click", () => showToast(button.dataset.resourceContent)));

  /* Focus timer. */
  const timerDisplay = document.querySelector("[data-timer-display]");
  const timerButton = document.querySelector("[data-timer-toggle]");
  const timerStatus = document.querySelector("[data-timer-status]");
  const presets = Array.from(document.querySelectorAll("[data-minutes]"));
  let timerLength = 25 * 60;
  let remaining = timerLength;
  let interval;
  function renderTimer() {
    if (timerDisplay) timerDisplay.textContent = `${String(Math.floor(remaining / 60)).padStart(2, "0")}:${String(remaining % 60).padStart(2, "0")}`;
  }
  function pauseTimer(message) {
    window.clearInterval(interval);
    interval = undefined;
    if (timerButton) timerButton.textContent = remaining > 0 ? "Continuar" : "Empezar de nuevo";
    if (timerStatus && message) timerStatus.textContent = message;
  }
  timerButton?.addEventListener("click", () => {
    if (interval) return pauseTimer("Sesión en pausa.");
    if (remaining <= 0) remaining = timerLength;
    timerButton.textContent = "Pausar";
    if (timerStatus) timerStatus.textContent = "Sesión de concentración en curso.";
    interval = window.setInterval(() => {
      remaining -= 1;
      renderTimer();
      if (remaining <= 0) {
        remaining = 0;
        renderTimer();
        pauseTimer("¡Buen trabajo! Completaste tu bloque.");
        showToast("Terminó tu bloque de concentración. Tómate un descanso.");
      }
    }, 1000);
  });
  document.querySelector("[data-timer-reset]")?.addEventListener("click", () => {
    window.clearInterval(interval);
    interval = undefined;
    remaining = timerLength;
    if (timerButton) timerButton.textContent = "Empezar";
    if (timerStatus) timerStatus.textContent = "Listo cuando tú lo estés.";
    renderTimer();
  });
  presets.forEach((button) => button.addEventListener("click", () => {
    window.clearInterval(interval);
    interval = undefined;
    timerLength = Number(button.dataset.minutes) * 60;
    remaining = timerLength;
    presets.forEach((item) => item.classList.toggle("is-active", item === button));
    if (timerButton) timerButton.textContent = "Empezar";
    if (timerStatus) timerStatus.textContent = "Listo cuando tú lo estés.";
    renderTimer();
  }));
  renderTimer();

  /* Arithmetic parser (no eval). */
  function calculate(input) {
    const source = String(input || "").replace(/[×x]/gi, "*").replace(/÷/g, "/").replace(/−/g, "-").trim();
    if (!source || !/^[\d.+*/()\-\s]+$/.test(source)) return null;
    const tokens = source.match(/(?:\d+\.?\d*|\.\d+)|[()+\-*/]/g) || [];
    if (tokens.join("") !== source.replace(/\s/g, "")) return null;
    let position = 0;
    function factor() {
      const token = tokens[position];
      if (token === "+" || token === "-") { position++; const value = factor(); return token === "-" ? -value : value; }
      if (token === "(") { position++; const value = expression(); if (tokens[position++] !== ")") throw new Error("parenthesis"); return value; }
      if (!token || !/^\d|^\./.test(token)) throw new Error("number");
      position++;
      return Number(token);
    }
    function term() {
      let value = factor();
      while (tokens[position] === "*" || tokens[position] === "/") {
        const op = tokens[position++]; const next = factor();
        if (op === "/" && next === 0) throw new Error("zero");
        value = op === "*" ? value * next : value / next;
      }
      return value;
    }
    function expression() {
      let value = term();
      while (tokens[position] === "+" || tokens[position] === "-") {
        const op = tokens[position++]; const next = term();
        value = op === "+" ? value + next : value - next;
      }
      return value;
    }
    try { const result = expression(); return position === tokens.length && Number.isFinite(result) ? result : null; }
    catch { return null; }
  }
  const calcInput = document.querySelector("[data-calc-input]");
  calcInput?.addEventListener("input", () => {
    const resultNode = document.querySelector("[data-calc-result]");
    const hint = document.querySelector("[data-calc-hint]");
    if (!calcInput.value.trim()) { if (resultNode) resultNode.textContent = "—"; return; }
    const value = calculate(calcInput.value);
    if (resultNode) resultNode.textContent = value === null ? "—" : new Intl.NumberFormat("es-PE", { maximumFractionDigits: 8 }).format(value);
    if (hint) hint.textContent = value === null ? "Revisa la operación. Usa números y operaciones básicas." : "Resultado calculado en tu navegador.";
  });
})();
