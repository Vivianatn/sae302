<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

header('Content-Type: text/html; charset=utf-8');

try {
  $stmt = $pdo->query("SELECT pseudo, message, created_at FROM chat ORDER BY id DESC LIMIT 10");
  $rows = $stmt->fetchAll();
  $rows = array_reverse($rows);

  foreach ($rows as $r) {
    $pseudo = htmlspecialchars((string)$r['pseudo'], ENT_QUOTES, 'UTF-8');
    $message = htmlspecialchars((string)$r['message'], ENT_QUOTES, 'UTF-8');
    $time = date('H:i', strtotime((string)$r['created_at']));

    $isWizz = (mb_strtolower(trim($message)) === 'wizz');

    if ($isWizz) {
      echo '<div class="line wizz" data-wizz="1">';
      echo '<span class="time">[' . $time . ']</span> ';
      echo '<span class="pseudo">' . $pseudo . '</span> ';
      echo '<span class="sep">&gt;</span> ';
      echo '<span class="msg"><strong>WIZZ !</strong></span>';
      echo "</div>\n";
    } else {
      echo '<div class="line">';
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
