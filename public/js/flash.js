(() => {
  const flashes = document.querySelectorAll(".server-flash");

  flashes.forEach((flash) => {
    const delay = flash.classList.contains("server-flash--error") ? 9000 : 6000;
    let timer;

    const scheduleDismissal = (wait = delay) => {
      window.clearTimeout(timer);
      timer = window.setTimeout(() => {
        if (flash.matches(":hover") || flash.contains(document.activeElement)) {
          scheduleDismissal(1000);
          return;
        }

        flash.classList.add("is-dismissing");
        window.setTimeout(() => flash.remove(), 250);
      }, wait);
    };

    flash.addEventListener("pointerenter", () => window.clearTimeout(timer));
    flash.addEventListener("pointerleave", () => scheduleDismissal());
    flash.addEventListener("focusin", () => window.clearTimeout(timer));
    flash.addEventListener("focusout", () => scheduleDismissal());
    scheduleDismissal();
  });
})();
