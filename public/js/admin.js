(() => {
  "use strict";

  document.querySelectorAll("[data-admin-search]").forEach((input) => {
    input.addEventListener("input", () => {
      const section = input.dataset.adminSearch;
      const query = input.value.normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase().trim();
      document.querySelectorAll(`[data-admin-row="${section}"]`).forEach((row) => {
        const content = (row.dataset.search || row.textContent).normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase();
        row.hidden = query !== "" && !content.includes(query);
      });
    });
  });

  document.querySelectorAll("form[data-confirm]").forEach((form) => {
    form.addEventListener("submit", (event) => {
      if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
  });
})();
