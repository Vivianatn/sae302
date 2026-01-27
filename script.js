(function () {
  // =========================
  // MODAL "CRÉER"
  // =========================
  const modal = document.getElementById("createModal");

  if (modal) {
    const url = new URL(window.location.href);
    const shouldOpen = url.searchParams.get("create") === "1";

    function openModal() {
      modal.classList.add("is-open");
      modal.setAttribute("aria-hidden", "false");
      document.body.style.overflow = "hidden";
    }

    function closeModal() {
      modal.classList.remove("is-open");
      modal.setAttribute("aria-hidden", "true");
      document.body.style.overflow = "";

      const u = new URL(window.location.href);
      u.searchParams.delete("create");
      window.history.replaceState({}, "", u.toString());
    }

    if (shouldOpen) openModal();

    modal.addEventListener("click", (e) => {
      const t = e.target;
      if (t && t.dataset && t.dataset.close === "1") closeModal();
    });

    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && modal.classList.contains("is-open")) closeModal();
    });
  }

  // =========================
  // CLICK HANDLER : LIKE + RÉACTIONS
  // =========================
  document.addEventListener("click", (e) => {
    // ---------- LIKE ----------
    const likeBtn = e.target.closest('[data-like="1"]');
    if (likeBtn) {
      const postId = likeBtn.getAttribute("data-post-id") || "post-unknown";
      const icon = likeBtn.querySelector(".like-icon");
      const countEl = likeBtn.querySelector(".like-count");
      if (!countEl) return;

      const key = "liked_" + postId;
      const liked = localStorage.getItem(key) === "1";
      const newLiked = !liked;

      localStorage.setItem(key, newLiked ? "1" : "0");

      // compteur +1 / -1
      let count = parseInt(countEl.textContent || "0", 10);
      count = newLiked ? count + 1 : Math.max(0, count - 1);
      countEl.textContent = String(count);

      // UI
      likeBtn.classList.toggle("is-liked", newLiked);
      likeBtn.setAttribute("aria-pressed", newLiked ? "true" : "false");

      // swap img coeur
      if (icon) {
        icon.src = newLiked ? "images/coeur-plein.svg" : "images/coeur-vide.svg";
      }

      return;
    }

    // ---------- TOGGLE RÉACTIONS ----------
    const toggleBtn = e.target.closest('[data-reactions-toggle="1"]');
    if (toggleBtn) {
      // ⚠️ IMPORTANT : on ouvre/ferme les réactions DU MÊME POST
      // (ça évite les bugs à cause des ids dupliqués)
      const post = toggleBtn.closest(".content-post");
      const panel = post ? post.querySelector(".reactions") : null;
      if (!panel) return;

      const isOpen = toggleBtn.getAttribute("aria-expanded") === "true";

      toggleBtn.setAttribute("aria-expanded", String(!isOpen));
      toggleBtn.classList.toggle("open", !isOpen);

      panel.hidden = isOpen;
    }
  });

  // =========================
  // RESTORE LIKES AU CHARGEMENT
  // =========================
  document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll('[data-like="1"]').forEach((btn) => {
      const postId = btn.getAttribute("data-post-id") || "post-unknown";
      const key = "liked_" + postId;
      const liked = localStorage.getItem(key) === "1";

      btn.classList.toggle("is-liked", liked);
      btn.setAttribute("aria-pressed", liked ? "true" : "false");

      const icon = btn.querySelector(".like-icon");
      if (icon) {
        icon.src = liked ? "images/coeur-plein.svg" : "images/coeur-vide.svg";
      }
    });
  });

  // =========================
  // COMPTEUR DYNAMIQUE DE RÉACTIONS (corrigé)
  // =========================
  function updateReactionCounts() {
    document.querySelectorAll(".content-post").forEach((post) => {
      const btn = post.querySelector('.reaction-toggle[data-reactions-toggle="1"]');
      if (!btn) return;

      const panel = post.querySelector(".reactions");
      const count = panel ? panel.querySelectorAll(".reaction").length : 0;

      // Le 1er span du bouton = label "Réactions X"
      const labelSpan = btn.querySelector("span");
      if (!labelSpan) return;

      labelSpan.textContent = `Réactions ${count}`;
    });
  }

  document.addEventListener("DOMContentLoaded", updateReactionCounts);
  // Si tu ajoutes des réactions dynamiquement plus tard, rappelle updateReactionCounts()
})();

// ===== SWITCH BULLES DE CHAT =====
document.addEventListener("click", (e) => {
  const tab = e.target.closest(".chat-tab");
  if (!tab) return;

  const target = tab.getAttribute("data-chat-tab");

  document.querySelectorAll(".chat-tab").forEach(t =>
    t.classList.toggle("active", t === tab)
  );

  document.querySelectorAll(".chat-panel").forEach(panel =>
    panel.classList.toggle(
      "active",
      panel.getAttribute("data-chat-panel") === target
    )
  );
});
