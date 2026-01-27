<?php
declare(strict_types=1);

header('Content-Type: text/html; charset=utf-8');

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

require __DIR__ . '/config.php';

$myPseudo = trim((string)($_SESSION['pseudo'] ?? ''));

try {
  $stmt = $pdo->query("SELECT pseudo, message, created_at, room FROM chat ORDER BY id DESC LIMIT 10");
  $rows = $stmt->fetchAll();
  $rows = array_reverse($rows);

  foreach ($rows as $r) {
    $pseudoRaw = (string)$r['pseudo'];
    $messageRaw = (string)$r['message'];

    $pseudo = htmlspecialchars($pseudoRaw, ENT_QUOTES, 'UTF-8');
    $message = htmlspecialchars($messageRaw, ENT_QUOTES, 'UTF-8');
    $time = date('H:i', strtotime((string)$r['created_at']));

    $isWizz = (mb_strtolower(trim($messageRaw)) === 'wizz');
    $isMe = ($myPseudo !== '' && $pseudoRaw === $myPseudo);

    $lineClass = 'line' . ($isWizz ? ' wizz' : '') . ($isMe ? ' me' : '');
    $wizzAttr = $isWizz ? ' data-wizz="1"' : '';

    if ($isWizz) {
      echo '<div class="' . $lineClass . '"' . $wizzAttr . '>';
      echo '<span class="time">[' . $time . ']</span> ';
      echo '<span class="pseudo">' . $pseudo . '</span> ';
      echo '<span class="sep">&gt;</span> ';
      echo '<span class="msg"><strong>WIZZ !</strong></span>';
      echo "</div>\n";
    } else {
      echo '<div class="' . $lineClass . '"' . $wizzAttr . '>';
      echo '<span class="time">[' . $time . ']</span> ';
      echo '<span class="pseudo">' . $pseudo . '</span> ';
      echo '<span class="sep">&gt;</span> ';
      echo '<span class="msg">' . $message . '</span>';
      echo "</div>\n";
    }
  }
} catch (Throwable $e) {
  echo "Erreur affichage";
}
