<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

require __DIR__ . '/config.php';

/* ✅ Pseudo depuis la session (profil.php) */
$pseudo = trim((string)($_SESSION['pseudo'] ?? ''));

/* ✅ Message depuis GET */
$message = isset($_GET['message']) ? trim((string)$_GET['message']) : '';

function json_error(string $msg, int $code = 400): void {
  http_response_code($code);
  echo json_encode(['ok' => false, 'error' => $msg], JSON_UNESCAPED_UNICODE);
  exit;
}

if ($pseudo === '') json_error("Pseudo non défini. Va dans Profil.");
if ($message === '') json_error("Message obligatoire.");
if (mb_strlen($pseudo) > 50) json_error("Pseudo trop long (50 max).");
if (mb_strlen($message) > 500) json_error("Message trop long (500 max).");

try {
  // ...anti-spam désactivé...

  $insert = $pdo->prepare("INSERT INTO chat (pseudo, message, room) VALUES (?, ?, ?)");
  $insert->execute([$pseudo, $message, 'general']);

  echo json_encode(['ok' => true], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
  json_error("Erreur serveur.", 500);
}
