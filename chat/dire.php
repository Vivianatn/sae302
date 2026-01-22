<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');

$pseudo = isset($_GET['pseudo']) ? trim((string)$_GET['pseudo']) : '';
$message = isset($_GET['message']) ? trim((string)$_GET['message']) : '';

function json_error(string $msg, int $code = 400): void {
  http_response_code($code);
  echo json_encode(['ok' => false, 'error' => $msg], JSON_UNESCAPED_UNICODE);
  exit;
}

if ($pseudo === '' || $message === '') json_error("Pseudo et message obligatoires.");
if (mb_strlen($pseudo) > 50) json_error("Pseudo trop long (50 max).");
if (mb_strlen($message) > 500) json_error("Message trop long (500 max).");

try {
  // anti-spam: 2 secondes entre messages d'un même pseudo
  $stmt = $pdo->prepare("SELECT created_at FROM chat WHERE pseudo = ? ORDER BY id DESC LIMIT 1");
  $stmt->execute([$pseudo]);
  $last = $stmt->fetchColumn();

  if ($last) {
    $lastTime = strtotime((string)$last);
    if (time() - $lastTime < 2) json_error("Trop rapide : attends 2 secondes.");
  }

  $insert = $pdo->prepare("INSERT INTO chat (pseudo, message) VALUES (?, ?)");
  $insert->execute([$pseudo, $message]);

  echo json_encode(['ok' => true], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
  json_error("Erreur serveur.", 500);
}
