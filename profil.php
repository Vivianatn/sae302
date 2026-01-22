<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) session_start();

/* ===== Token session (identifie l’utilisateur sur CE navigateur) ===== */
if (empty($_SESSION['user_token'])) {
  $_SESSION['user_token'] = bin2hex(random_bytes(16)); // 32 chars
}
$myToken = (string)$_SESSION['user_token'];

require 'header.php';

/* ===== Avatars dispo (tes fichiers réels) ===== */
$allowedAvatars = ['1','2','3','4','5'];
$avatarFiles = [
  '1' => 'profil1.jpg',
  '2' => 'profil2.jpg',
  '3' => 'profil3.png',
  '4' => 'profil4.jpg',
  '5' => 'profil5.jpg',
];

/* ===== Sauvegarde avatar choisi ===== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['set_avatar'])) {
  $a = (string)($_POST['avatar'] ?? '');
  if (in_array($a, $allowedAvatars, true)) {
    $_SESSION['avatar'] = $a;
    $_SESSION['avatar_saved'] = true; // ✅ validé
  }
}

/* défaut avatar */
if (!isset($_SESSION['avatar']) || !isset($avatarFiles[(string)$_SESSION['avatar']])) {
  $_SESSION['avatar'] = '1';
}
$myAvatar = (string)$_SESSION['avatar'];
$avatarSaved = (bool)($_SESSION['avatar_saved'] ?? false);

/* ===== Sauvegarde pseudo en session ===== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['set_pseudo'])) {
  $p = trim((string)($_POST['pseudo'] ?? ''));
  if ($p !== '' && mb_strlen($p) <= 50) {
    $_SESSION['pseudo'] = $p;
  }
}
$myPseudo = (string)($_SESSION['pseudo'] ?? '');

/* ===== BDD ===== */
require __DIR__ . '/chat/config.php';

/* ===== Récupérer UNIQUEMENT MES posts (par user_token) ===== */
$posts = [];
try {
  $stmt = $pdo->prepare("
    SELECT id, contenu, image, created_at
    FROM post
    WHERE user_token = ?
    ORDER BY id DESC
  ");
  $stmt->execute([$myToken]);
  $posts = $stmt->fetchAll();
} catch (Throwable $e) {
  $posts = [];
}

$postCount = count($posts);

function e(string $s): string {
  return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
?>

<main class="srcol profile-page">

  <section class="profile-card" aria-label="Profil utilisateur">
    <div class="profile-card__avatar <?= $avatarSaved ? '' : 'is-pending' ?>">
      <img src="images/<?= e($avatarFiles[$myAvatar]) ?>" alt="Photo de profil">
    </div>

    <div class="profile-card__info">
      <h1 class="profile-card__name">
        <?= e($myPseudo !== '' ? $myPseudo : "Nom d’utilisateur") ?>
      </h1>

      <p class="profile-card__desc">Description</p>

      <div class="profile-card__stats" aria-label="Statistiques">
        <div class="stat">
          <span class="stat__number"><?= (int)$postCount ?></span>
          <span class="stat__label">Posts</span>
        </div>
        <div class="stat">
          <span class="stat__number">0</span>
          <span class="stat__label">Abonnés</span>
        </div>
        <div class="stat">
          <span class="stat__number">0</span>
          <span class="stat__label">Abonnements</span>
        </div>
      </div>

      <!-- Formulaire pseudo -->
      <form class="profile-form" method="post" action="profil.php">
        <label class="profile-label" for="pseudo">
          Ton pseudo (obligatoire pour poster)
        </label>

        <div class="profile-form__row">
          <input
            class="profile-input"
            type="text"
            id="pseudo"
            name="pseudo"
            maxlength="50"
            required
            value="<?= e($myPseudo) ?>"
            placeholder="Ex: Thimote"
          >
          <button class="profile-btn" type="submit" name="set_pseudo" value="1">
            Enregistrer
          </button>
        </div>
      </form>

      <!-- Choix avatar -->
      <form class="avatar-picker" method="post" action="profil.php">
        <p class="avatar-picker__title">Choisis ta photo de profil</p>

        <div class="avatar-picker__grid">
          <?php foreach ($allowedAvatars as $a): ?>
            <label class="avatar-choice">
              <input
                type="radio"
                name="avatar"
                value="<?= e($a) ?>"
                <?= ($myAvatar === $a) ? 'checked' : '' ?>
              >
              <img src="images/<?= e($avatarFiles[$a]) ?>" alt="Avatar <?= e($a) ?>">
            </label>
          <?php endforeach; ?>
        </div>

        <button class="profile-btn" type="submit" name="set_avatar" value="1">
          Enregistrer l’avatar
        </button>
      </form>

    </div>
  </section>

  <h2 class="profile-title">Vos Posts</h2>

  <?php if (!$posts): ?>
    <section class="profile-empty" aria-label="Liste des posts">
      Aucun post pour le moment.
      <?php if ($myPseudo === ''): ?>
        <br><br>
        <small>Définis ton pseudo ci-dessus pour pouvoir poster.</small>
      <?php endif; ?>
    </section>

  <?php else: ?>
    <section class="profile-posts" aria-label="Liste des posts">
      <?php foreach ($posts as $p): ?>
        <article class="content-post">
          <div class="post-info">
            <img
              src="images/<?= e($avatarFiles[$myAvatar]) ?>"
              alt="Profil"
              class="post-avatar"
            >
            <span class="post-username">
              <?= e($myPseudo !== '' ? $myPseudo : 'Utilisateur') ?>
            </span>
            <span class="post-time"><?= e(date('d/m H:i', strtotime((string)$p['created_at']))) ?></span>
          </div>

          <p class="post-text"><?= nl2br(e((string)$p['contenu'])) ?></p>

          <?php if (!empty($p['image'])): ?>
            <?php
              $file = (string)$p['image'];
              $ext  = strtolower(pathinfo($file, PATHINFO_EXTENSION));
              $src  = 'uploads/' . rawurlencode($file);
            ?>
            <?php if (in_array($ext, ['mp4','webm','mov'], true)): ?>
              <video class="post-media" controls>
                <source src="<?= e($src) ?>">
              </video>
            <?php else: ?>
              <img class="post-media" src="<?= e($src) ?>" alt="media">
            <?php endif; ?>
          <?php endif; ?>

          <div class="point">
            <div class="pointinfo1"></div>
            <div class="pointinfo2"></div>
            <div class="pointinfo3"></div>
          </div>
        </article>
      <?php endforeach; ?>
    </section>
  <?php endif; ?>

</main>

<?php require 'footer.php'; ?>
