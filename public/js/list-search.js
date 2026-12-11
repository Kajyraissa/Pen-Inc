// Recherche avec délai de déclenchement : la liste est rechargée (côté serveur)
// 400 ms après la dernière frappe. Les filtres (liste, date) se déclenchent au changement.
(function () {
  var DELAY_MS = 400;
  var form = document.querySelector("[data-list-form]");
  if (!form) return;

  var input = form.querySelector("[data-search-input]");
  var timer = null;
  var lastValue = input ? input.value : "";

  // Garde l'adresse courte : les champs vides ne sont pas envoyés.
  function prepare() {
    form.querySelectorAll("input[name], select[name]").forEach(function (el) {
      if (el.type !== "hidden" && el.value === "") el.disabled = true;
    });
  }

  // Retour arrière du navigateur (cache) : on réactive les champs.
  window.addEventListener("pageshow", function () {
    form.querySelectorAll("[disabled]").forEach(function (el) {
      el.disabled = false;
    });
  });

  function submitNow() {
    clearTimeout(timer);
    prepare();
    form.submit();
  }

  if (input) {
    input.addEventListener("input", function () {
      var value = input.value.trim();
      if (value === lastValue.trim()) return;
      lastValue = input.value;
      clearTimeout(timer);
      timer = setTimeout(submitNow, DELAY_MS);
    });

    // Après rechargement, on redonne le focus au champ en plaçant le curseur à la fin.
    if (input.value !== "") {
      input.focus();
      var end = input.value.length;
      input.setSelectionRange(end, end);
    }
  }

  form.querySelectorAll("[data-filter-input]").forEach(function (el) {
    el.addEventListener("change", submitNow);
  });

  form.addEventListener("submit", function () {
    clearTimeout(timer);
    prepare();
  });
})();
