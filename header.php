<?php
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<header class="side-header">
  <aside class="sidebar">
    <nav class="side-nav" aria-label="Navigation principale">
      <ul class="nav-toto">

        <li class="nav-logo">
          <a href="index.php" class="nav-link-logo">
            <img src="images/logo.png" alt="Logo du site">
          </a>
        </li>

        <li class="nav-search">
          <img src="images/Search, CouleurGris.svg" alt="Loupe de recherche" class="nav-icon">
          <label for="search" class="nav-label"></label>
          <input type="text" id="search" class="nav-input" placeholder="Rechercher...">
        </li>

        <li class="nav-item"><a href="chat.php" class="nav-link">
          <img src="images/Chat, CouleurGris.svg" alt="Chat">Chat</a></li>
<?php
$currentUrl = $_SERVER['REQUEST_URI'] ?? '/ws302/index.php';
$sep = (strpos($currentUrl, '?') !== false) ? '&' : '?';
$createUrl = $currentUrl . $sep . 'create=1';
?>

<li class="nav-item">
  <a href="<?= htmlspecialchars($createUrl, ENT_QUOTES, 'UTF-8') ?>" class="nav-link">
    <img src="images/Plus, CouleurGris.svg" alt="Créer">Créer
  </a>
</li>

        <li class="nav-item"><a href="notification.php" class="nav-link">
          <img src="images/Notification, CouleurGris.svg" alt="Notification">Notifications</a></li>
        <li class="nav-item"><a href="profil.php" class="nav-link">
          <img src="images/Profil, CouleurGris.svg" alt="Profil">Profil</a></li>
      </ul>
    </nav>
  </aside>
</header>
