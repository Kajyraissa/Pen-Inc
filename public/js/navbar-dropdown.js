document.querySelectorAll("[data-dropdown-toggle]").forEach((toggle) => {
  const menu = document.getElementById(toggle.getAttribute("aria-controls"));
  if (!menu) return;

  const dropdown = toggle.closest(".dropdown");
  if (!dropdown) return;

  function closeDropdown() {
    menu.classList.remove("show");
    toggle.setAttribute("aria-expanded", "false");
  }

  toggle.addEventListener("click", () => {
    const shouldOpen = !menu.classList.contains("show");

    document.querySelectorAll(".category-dropdown .dropdown-menu.show").forEach((openMenu) => {
      openMenu.classList.remove("show");
      openMenu.closest(".dropdown")?.querySelector("[data-dropdown-toggle]")?.setAttribute("aria-expanded", "false");
    });

    if (shouldOpen) {
      menu.classList.add("show");
      toggle.setAttribute("aria-expanded", "true");
    }
  });

  menu.addEventListener("click", (event) => {
    if (event.target.closest("a")) closeDropdown();
  });

  document.addEventListener("click", (event) => {
    if (!dropdown.contains(event.target)) closeDropdown();
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && menu.classList.contains("show")) {
      closeDropdown();
      toggle.focus();
    }
  });
});
