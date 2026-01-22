<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$myPseudo = (string)($_SESSION['pseudo'] ?? '');
?>

<footer class="site-footer">
  <!-- Vide pour l'instant -->
</footer>

<div class="modal" id="createModal" aria-hidden="true">
  <div class="modal__overlay" data-close="1"></div>

  <div class="modal__content"
       role="dialog"
       aria-modal="true"
       aria-label="Créer un post">

    <button class="modal__close"
            type="button"
            data-close="1"
            aria-label="Fermer">×</button>

    <h2 class="modal__title">Créer un post</h2>

    <form class="create-form"
          action="post/post_cree.php"
          method="post"
          enctype="multipart/form-data">

      <!-- page de retour -->
      <input type="hidden"
             name="return"
             value="<?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? 'index.php', ENT_QUOTES, 'UTF-8') ?>">

      <!-- info utilisateur -->
      <label class="create-form__label">
        Pseudo
        <p class="create-form__me">
          Vous postez en tant que :
          <strong><?= htmlspecialchars($myPseudo ?: '—', ENT_QUOTES, 'UTF-8') ?></strong>
        </p>
      </label>

      <!-- texte -->
      <label class="create-form__label">
        Texte
        <textarea class="create-form__textarea"
                  name="contenu"
                  maxlength="2000"
                  required
                  placeholder="Écris ton post..."></textarea>
      </label>

      <!-- média -->
      <label class="create-form__label">
        Image ou vidéo (optionnel)
        <input class="create-form__file"
               type="file"
               name="media"
               accept="image/*,video/*">
      </label>

      <!-- actions -->
      <div class="create-form__actions">
        <button class="btn btn--ghost"
                type="button"
                data-close="1">Annuler</button>

        <button class="btn btn--primary"
                type="submit">Publier</button>
      </div>

    </form>
  </div>
</div>

<script src="script.js"></script>

</body>
</html>

