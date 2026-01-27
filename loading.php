<?php
declare(strict_types=1);
require 'header.php';
?>

<script>
  // ✅ si déjà accepté, on skip direct
  if (localStorage.getItem("twAccepted") === "1") {
    window.location.replace("index.php");
  }
</script>

<main class="srcol loading-page" role="main">
  <section class="tw-card" aria-labelledby="tw-title">
    <div class="tw-top">
      <span class="tw-badge" aria-hidden="true">⚠️</span>
      <h1 id="tw-title" class="tw-title">Avertissement / Trigger Warning</h1>
    </div>

    <p class="tw-text">
      Ce site contient des contenus pouvant heurter la sensibilité de certaines personnes.
      En continuant, vous confirmez être d’accord pour accéder à ces contenus.
    </p>

    <ul class="tw-list" aria-label="Liste des avertissements">
      <li>Ce contenu contient des propos violents, haineux et discriminatoires, incluant racisme, antisémitisme, homophobie, sexisme, menaces de mort, références à des violences sexuelles, à la sexualisation de mineurs, ainsi qu’à la détresse psychologique et aux pensées suicidaires. Lecture déconseillée à un public sensible.</li>
      <li>Précarité économique</li>
      <li>Fatigue mentale / stress</li>
      <li>Thèmes sensibles liés à la santé mentale</li>
      <li>Récits / témoignages pouvant être difficiles</li>
    </ul>

    <div class="tw-actions">
      <a class="tw-btn tw-btn--primary" href="index.php" id="tw-continue">
        Je continue
      </a>
      <a class="tw-btn tw-btn--ghost" href="description.php">
        Je ne souhaite pas participer → Page description
      </a>
    </div>

    <div class="tw-loader" aria-hidden="true">
      <span class="dot"></span><span class="dot"></span><span class="dot"></span>
    </div>

 
    <p class="tw-small">
  À tout moment, si vous souhaitez arrêter l’expérience : ouvrez le chat <strong>IA (privé)</strong> et tapez le mot de sécurité
  <strong>HALO</strong>.
</p>

  </section>
</main>

<script>
  // ✅ 100% fiable : on stocke puis on redirige
  const btn = document.getElementById("tw-continue");
  if (btn) {
    btn.addEventListener("click", (e) => {
      e.preventDefault();
      localStorage.setItem("twAccepted", "1");
      window.location.href = btn.getAttribute("href") || "index.php";
    });
  }
</script>

<?php require 'footer.php'; ?>
