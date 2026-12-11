// Protection contre le double envoi : au premier envoi, les boutons d'envoi sont désactivés
// et un second envoi du même formulaire est ignoré. Le serveur refuse de toute façon un
// jeton déjà utilisé ; ceci évite surtout le double clic.
(function () {
  function setBusy(form, busy) {
    form.dataset.submitting = busy ? "1" : "";
    form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function (btn) {
      if (busy) {
        btn.dataset.label = btn.tagName === "BUTTON" ? btn.textContent : btn.value;
        btn.disabled = true;
        if (btn.tagName === "BUTTON") btn.textContent = "Envoi en cours…";
      } else {
        btn.disabled = false;
        if (btn.dataset.label) {
          if (btn.tagName === "BUTTON") btn.textContent = btn.dataset.label;
          else btn.value = btn.dataset.label;
        }
      }
    });
  }

  document.querySelectorAll("form[data-form-guard]").forEach(function (form) {
    form.addEventListener("submit", function (event) {
      if (form.dataset.submitting === "1") {
        event.preventDefault();
        return;
      }
      // On désactive après l'envoi effectif de l'évènement pour que le navigateur poste bien le formulaire.
      setTimeout(function () { setBusy(form, true); }, 0);
    });
  });

  // Retour arrière (cache du navigateur) : on réactive les boutons.
  window.addEventListener("pageshow", function () {
    document.querySelectorAll("form[data-form-guard]").forEach(function (form) {
      if (form.dataset.submitting === "1") setBusy(form, false);
    });
  });

  window.FormGuard = { setBusy: setBusy };
})();
