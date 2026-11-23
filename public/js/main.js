/* Landing page interactions. Authentication and records are handled by Laravel. */
(() => {
  "use strict";

  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const header = document.getElementById("siteHeader");
  const progress = document.querySelector(".scroll-progress span");
  const toast = document.getElementById("toast");
  let toastTimer;

  function showToast(message) {
    if (!toast) return;
    toast.textContent = message;
    toast.classList.add("is-visible");
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(() => toast.classList.remove("is-visible"), 3000);
  }

  let scrollQueued = false;
  function updateScroll() {
    header?.classList.toggle("is-scrolled", window.scrollY > 8);
    if (progress) {
      const max = document.documentElement.scrollHeight - window.innerHeight;
      progress.style.transform = `scaleX(${max > 0 ? Math.min(window.scrollY / max, 1) : 0})`;
    }
    scrollQueued = false;
  }
  window.addEventListener("scroll", () => {
    if (scrollQueued) return;
    scrollQueued = true;
    window.requestAnimationFrame(updateScroll);
  }, { passive: true });
  updateScroll();

  const revealItems = document.querySelectorAll(".reveal");
  if (reduceMotion || !("IntersectionObserver" in window)) {
    revealItems.forEach((item) => item.classList.add("is-visible"));
  } else {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-visible");
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: "0px 0px -6% 0px" });
    revealItems.forEach((item) => observer.observe(item));
  }

  /* Header menu */
  const menuButton = document.getElementById("menuBtn");
  const mobileMenu = document.getElementById("mobileMenu");
  const main = document.getElementById("main");
  const footer = document.querySelector(".site-footer");
  function setMenu(open) {
    if (!menuButton || !mobileMenu || (menuButton.getAttribute("aria-expanded") === "true") === open) return;
    menuButton.setAttribute("aria-expanded", String(open));
    menuButton.setAttribute("aria-label", open ? "Cerrar menú" : "Abrir menú");
    mobileMenu.classList.toggle("is-open", open);
    mobileMenu.setAttribute("aria-hidden", String(!open));
    document.body.classList.toggle("menu-open", open);
    if (open) {
      mobileMenu.removeAttribute("inert");
      main?.setAttribute("inert", "");
      footer?.setAttribute("inert", "");
      window.setTimeout(() => mobileMenu.querySelector("a,button")?.focus(), 250);
    } else {
      mobileMenu.setAttribute("inert", "");
      main?.removeAttribute("inert");
      footer?.removeAttribute("inert");
      if (mobileMenu.contains(document.activeElement)) menuButton.focus();
    }
  }
  if (mobileMenu) mobileMenu.setAttribute("inert", "");
  menuButton?.addEventListener("click", () => setMenu(menuButton.getAttribute("aria-expanded") !== "true"));
  mobileMenu?.querySelectorAll("a").forEach((link) => link.addEventListener("click", () => setMenu(false)));
  document.addEventListener("keydown", (event) => { if (event.key === "Escape") setMenu(false); });
  window.matchMedia("(min-width: 941px)").addEventListener?.("change", (event) => { if (event.matches) setMenu(false); });

  /* Login / register modal: forms post to Laravel session-auth routes. */
  const authDialog = document.getElementById("authDialog");
  const authTabs = [
    document.getElementById("authTabLogin"),
    document.getElementById("authTabRegister")
  ].filter(Boolean);
  function setAuthTab(tabName, focus = false) {
    const register = tabName === "register";
    const loginTab = document.getElementById("authTabLogin");
    const registerTab = document.getElementById("authTabRegister");
    const loginPanel = document.getElementById("authPanelLogin");
    const registerPanel = document.getElementById("authPanelRegister");
    loginTab?.classList.toggle("is-active", !register);
    registerTab?.classList.toggle("is-active", register);
    loginTab?.setAttribute("aria-selected", String(!register));
    registerTab?.setAttribute("aria-selected", String(register));
    if (loginPanel) loginPanel.hidden = register;
    if (registerPanel) registerPanel.hidden = !register;
    if (focus) document.getElementById(register ? "registerName" : "loginEmail")?.focus();
  }
  authTabs.forEach((tab) => tab.addEventListener("click", () => setAuthTab(tab.id === "authTabRegister" ? "register" : "login")));
  document.querySelectorAll("[data-auth-tab]").forEach((button) => button.addEventListener("click", () => setAuthTab(button.dataset.authTab, true)));
  const registerRole = document.getElementById("registerRole");
  const evidenceFields = document.querySelector("[data-teacher-evidence-fields]");
  function syncTeacherEvidenceFields() {
    const required = registerRole?.value === "teacher";
    if (evidenceFields) evidenceFields.hidden = !required;
    evidenceFields?.querySelectorAll("[data-teacher-required]").forEach((field) => { field.required = required; });
  }
  registerRole?.addEventListener("change", syncTeacherEvidenceFields);
  const evidenceList = document.querySelector("[data-evidence-list]");
  const evidenceTemplate = document.getElementById("teacherEvidenceTemplate");
  const addEvidenceButton = document.querySelector("[data-add-evidence]");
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
    if (addEvidenceButton) addEvidenceButton.disabled = rows.length >= 5;
    syncTeacherEvidenceFields();
  }
  addEvidenceButton?.addEventListener("click", () => {
    if (!evidenceTemplate || !evidenceList || evidenceList.querySelectorAll("[data-evidence-row]").length >= 5) return;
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
  syncTeacherEvidenceFields();

  function closeOpenDialogs(except) {
    document.querySelectorAll("dialog[open]").forEach((dialog) => {
      if (dialog !== except) dialog.close();
    });
  }
  function openAuth(tab = "login", role = null) {
    setMenu(false);
    closeOpenDialogs(authDialog);
    setAuthTab(tab);
    if (role && document.getElementById("registerRole")) {
      document.getElementById("registerRole").value = role;
      syncTeacherEvidenceFields();
    }
    if (authDialog?.showModal && !authDialog.open) authDialog.showModal();
    window.setTimeout(() => document.getElementById(tab === "register" ? "registerName" : "loginEmail")?.focus(), 50);
  }
  document.querySelectorAll("[data-open-auth]").forEach((button) => {
    button.addEventListener("click", () => openAuth(button.dataset.openAuth || "login", button.dataset.registerRole || null));
  });
  authDialog?.querySelector("[data-close-auth]")?.addEventListener("click", () => authDialog.close());
  authDialog?.addEventListener("click", (event) => { if (event.target === authDialog) authDialog.close(); });
  if (authDialog?.dataset.autoOpen === "true") {
    const tab = authDialog.dataset.autoTab || "login";
    openAuth(tab);
  } else if (new URLSearchParams(location.search).get("acceso")) {
    openAuth(new URLSearchParams(location.search).get("acceso"));
  }

  /* Booking dialog. Reservations are authenticated, server-side records. */
  const bookingDialog = document.getElementById("bookingDialog");
  const bookingForm = document.getElementById("bookingForm");
  const bookingSuccess = document.getElementById("bookingSuccess");
  const bookingError = document.getElementById("bookingError");
  document.querySelectorAll("[data-book]").forEach((button) => {
    button.addEventListener("click", () => {
      const card = button.closest(".class-card");
      if (!card || !bookingDialog) return;
      document.getElementById("bookingClass").textContent = card.dataset.title || "Clase virtual";
      document.getElementById("bookingMeta").textContent = `${card.dataset.teacher || "Docente"} · ${card.dataset.schedule || "Horario por confirmar"}`;
      if (bookingForm) {
        bookingForm.action = card.dataset.bookingUrl || "/";
        const classId = card.dataset.bookingUrl?.match(/\/clases\/(\d+)\/reservar/)?.[1] || "";
        const idInput = document.getElementById("bookingClassId");
        if (idInput) idInput.value = classId;
        bookingForm.hidden = false;
      }
      if (bookingSuccess) bookingSuccess.hidden = true;
      if (bookingError) { bookingError.hidden = true; bookingError.textContent = ""; }
      bookingDialog.showModal();
    });
  });

  bookingForm?.addEventListener("submit", async (event) => {
    event.preventDefault();
    const submit = bookingForm.querySelector('[type="submit"]');
    if (submit) submit.disabled = true;
    try {
      const response = await fetch(bookingForm.action, {
        method: "POST",
        headers: {
          "Accept": "application/json",
          "X-Requested-With": "XMLHttpRequest",
          "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')?.content || ""
        },
        body: new FormData(bookingForm),
        credentials: "same-origin"
      });
      const result = await response.json().catch(() => ({}));
      if (!response.ok) throw new Error(result.message || "No se pudo reservar la clase.");
      bookingForm.hidden = true;
      if (bookingSuccess) bookingSuccess.hidden = false;
      showToast(result.message || "Tu cupo está reservado.");
    } catch (error) {
      if (bookingError) {
        bookingError.textContent = error.message || "No se pudo reservar. Inicia sesión con una cuenta de estudiante.";
        bookingError.hidden = false;
      }
    } finally {
      if (submit) submit.disabled = false;
    }
  });

  document.querySelectorAll("[data-open-publish]").forEach((button) => {
    button.addEventListener("click", () => {
      setMenu(false);
      document.getElementById("publishDialog")?.showModal();
    });
  });
  const publishDialog = document.getElementById("publishDialog");
  if (publishDialog?.dataset.autoOpen === "true") publishDialog.showModal();

  document.querySelectorAll("[data-close-dialog]").forEach((button) => {
    button.addEventListener("click", () => button.closest("dialog")?.close());
  });
  document.querySelectorAll("dialog").forEach((dialog) => {
    dialog.addEventListener("click", (event) => { if (event.target === dialog) dialog.close(); });
  });

  /* Student bookmarks are authenticated records stored by Laravel. */
  document.querySelectorAll("[data-bookmark]").forEach((button) => {
    button.addEventListener("click", async () => {
      button.disabled = true;
      try {
        const response = await fetch(button.dataset.bookmarkUrl, {
          method: "POST",
          headers: {
            "Accept": "application/json",
            "X-Requested-With": "XMLHttpRequest",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')?.content || ""
          },
          credentials: "same-origin"
        });
        const result = await response.json().catch(() => ({}));
        if (!response.ok) throw new Error(result.message || "No se pudo guardar la clase.");
        button.setAttribute("aria-pressed", String(result.saved));
        showToast(result.message);
      } catch (error) {
        showToast(error.message || "Inicia sesión como estudiante para guardar clases.");
      } finally {
        button.disabled = false;
      }
    });
  });

  /* Search and filters for classes already rendered by Laravel. */
  const classCards = Array.from(document.querySelectorAll(".class-card"));
  const classSearch = document.getElementById("classSearch");
  const gradeFilter = document.getElementById("gradeFilter");
  const resultCount = document.getElementById("resultsCount");
  const emptyState = document.getElementById("emptyState");
  const subjectChips = Array.from(document.querySelectorAll(".chip[data-subject]"));
  const filters = { subject: "all", grade: "all", query: "" };
  const normalize = (value) => String(value || "").normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase().trim();
  function applyFilters() {
    const query = normalize(filters.query);
    let visible = 0;
    classCards.forEach((card) => {
      const matches = (filters.subject === "all" || card.dataset.subject === filters.subject)
        && (filters.grade === "all" || card.dataset.grade === filters.grade)
        && (!query || normalize(card.dataset.search || card.textContent).includes(query));
      card.hidden = !matches;
      if (matches) visible += 1;
    });
    if (resultCount) resultCount.textContent = `${visible} ${visible === 1 ? "clase gratuita" : "clases gratuitas"}`;
    if (emptyState) emptyState.hidden = visible !== 0;
  }
  subjectChips.forEach((chip) => chip.addEventListener("click", () => {
    filters.subject = chip.dataset.subject;
    subjectChips.forEach((item) => {
      const active = item === chip;
      item.classList.toggle("is-active", active);
      item.setAttribute("aria-pressed", String(active));
    });
    applyFilters();
  }));
  classSearch?.addEventListener("input", () => { filters.query = classSearch.value; applyFilters(); });
  gradeFilter?.addEventListener("change", () => { filters.grade = gradeFilter.value; applyFilters(); });
  document.getElementById("clearFilters")?.addEventListener("click", () => {
    filters.subject = "all"; filters.grade = "all"; filters.query = "";
    if (classSearch) classSearch.value = "";
    if (gradeFilter) gradeFilter.value = "all";
    subjectChips.forEach((item) => {
      const active = item.dataset.subject === "all";
      item.classList.toggle("is-active", active);
      item.setAttribute("aria-pressed", String(active));
    });
    applyFilters();
  });
  document.getElementById("emptyClear")?.addEventListener("click", () => {
    document.getElementById("clearFilters")?.click();
    classSearch?.focus();
  });
  document.getElementById("heroSearch")?.addEventListener("submit", (event) => {
    event.preventDefault();
    const subject = document.getElementById("heroSubject")?.value || "";
    filters.query = subject;
    filters.grade = document.getElementById("heroGrade")?.value || "all";
    if (classSearch) classSearch.value = subject;
    if (gradeFilter) gradeFilter.value = filters.grade;
    applyFilters();
    document.getElementById("explorar")?.scrollIntoView({ behavior: reduceMotion ? "auto" : "smooth" });
  });
  document.querySelectorAll("[data-quick]").forEach((button) => button.addEventListener("click", () => {
    const input = document.getElementById("heroSubject");
    if (input) input.value = button.dataset.quick;
    document.getElementById("heroSearch")?.requestSubmit();
  }));

  /* Profile switcher and FAQ accordion. */
  const tabs = Array.from(document.querySelectorAll('[role="tab"]'));
  tabs.forEach((tab) => tab.addEventListener("click", () => {
    tabs.forEach((other) => {
      const active = other === tab;
      other.classList.toggle("is-active", active);
      other.setAttribute("aria-selected", String(active));
      const panel = document.getElementById(other.getAttribute("aria-controls"));
      if (panel) panel.hidden = !active;
    });
  }));
  document.querySelectorAll(".faq__item").forEach((item) => {
    const button = item.querySelector(".faq__q");
    button?.addEventListener("click", () => {
      const wasOpen = item.classList.contains("is-open");
      document.querySelectorAll(".faq__item").forEach((other) => {
        other.classList.remove("is-open");
        other.querySelector(".faq__q")?.setAttribute("aria-expanded", "false");
      });
      if (!wasOpen) {
        item.classList.add("is-open");
        button.setAttribute("aria-expanded", "true");
      }
    });
  });
  document.querySelectorAll("[data-toast]").forEach((button) => button.addEventListener("click", () => showToast(button.dataset.toast)));

  /* Counters use real database totals supplied by the landing controller. */
  document.querySelectorAll("[data-count]").forEach((counter) => {
    const target = Number(counter.dataset.count);
    const suffix = counter.dataset.suffix || "";
    if (!Number.isFinite(target)) return;
    counter.textContent = `${target.toLocaleString("es-PE")}${suffix}`;
  });
})();
