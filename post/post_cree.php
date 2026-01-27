<?php require dirname(__DIR__) . '/prevention.php'; ?>
<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) session_start();

require __DIR__ . '/../chat/config.php';
header('Content-Type: text/html; charset=utf-8');

/* ===== Token session (lie les posts à CET utilisateur) ===== */
if (empty($_SESSION['user_token'])) {
  $_SESSION['user_token'] = bin2hex(random_bytes(16));
}
$userToken = (string)$_SESSION['user_token'];

/* ===== helpers ===== */
function back_to_create(string $return, string $err = ''): void {
  $sep = (strpos($return, '?') !== false) ? '&' : '?';
  $url = $return . $sep . 'create=1';
  if ($err !== '') $url .= '&err=' . rawurlencode($err);
  header('Location: ' . $url);
  exit;
}

function safe_return(string $url): string {
  if ($url === '' || preg_match('~^https?://~i', $url)) return 'index.php';

  $parts = parse_url($url);
  $path  = $parts['path'] ?? 'index.php';
  $query = $parts['query'] ?? '';

  if ($path === '' || strpos($path, '..') !== false) $path = 'index.php';

  parse_str($query, $q);
  unset($q['create'], $q['err']);
  $newQuery = http_build_query($q);

  return $path . ($newQuery ? '?' . $newQuery : '');
}

$return = safe_return((string)($_POST['return'] ?? 'index.php'));

$pseudo  = trim((string)($_SESSION['pseudo'] ?? ''));
$contenu = trim((string)($_POST['contenu'] ?? ''));

if ($pseudo === '' || $contenu === '') back_to_create($return, 'Pseudo ou contenu vide');
if (mb_strlen($pseudo) > 50) back_to_create($return, 'Pseudo trop long');
if (mb_strlen($contenu) > 2000) back_to_create($return, 'Contenu trop long');

$filename = null;

/* ===== upload optionnel (dans /pub) ===== */
if (isset($_FILES['media']) && $_FILES['media']['error'] !== UPLOAD_ERR_NO_FILE) {

  if ($_FILES['media']['error'] !== UPLOAD_ERR_OK) back_to_create($return, 'Erreur upload');

  $maxSize = 10 * 1024 * 1024;
  if (!isset($_FILES['media']['size']) || (int)$_FILES['media']['size'] > $maxSize) {
    back_to_create($return, 'Fichier trop lourd');
  }

  $root = realpath(__DIR__ . '/..');
  if ($root === false) back_to_create($return, 'Root introuvable');

  // ✅ dossier pub
  $uploadDir = $root . '/pub';
  if (!is_dir($uploadDir)) {
    if (!mkdir($uploadDir, 0777, true) && !is_dir($uploadDir)) {
      back_to_create($return, 'pub non créable');
    }
  }

  $ext = strtolower(pathinfo((string)$_FILES['media']['name'], PATHINFO_EXTENSION));
  $allowedExt = ['jpg','jpeg','png','gif','webp','mp4','webm','mov'];
  if (!in_array($ext, $allowedExt, true)) back_to_create($return, 'Extension refusée');

  $finfo = new finfo(FILEINFO_MIME_TYPE);
  $mime = $finfo->file($_FILES['media']['tmp_name']);

  $allowedMime = [
    'image/jpeg','image/png','image/gif','image/webp',
    'video/mp4','video/webm','video/quicktime',
  ];
  if ($mime === false || !in_array($mime, $allowedMime, true)) back_to_create($return, 'MIME refusé');

  if (is_string($mime) && str_starts_with($mime, 'image/')) {
    if (@getimagesize($_FILES['media']['tmp_name']) === false) back_to_create($return, 'Image invalide');
  }

  $newName = bin2hex(random_bytes(16)) . '.' . $ext;
  $dest = $uploadDir . '/' . $newName;

  if (!move_uploaded_file($_FILES['media']['tmp_name'], $dest)) {
    back_to_create($return, 'move_uploaded_file a échoué');
  }

  $filename = $newName; // ✅ on stocke juste le nom dans la BDD
}

/* ===== insert ===== */
try {
  $stmt = $pdo->prepare("INSERT INTO post (pseudo, user_token, image, contenu) VALUES (?, ?, ?, ?)");
  $stmt->execute([$pseudo, $userToken, $filename, $contenu]);
} catch (Throwable $e) {
  @file_put_contents('/tmp/post_error.log', date('c') . ' | ' . $e->getMessage() . PHP_EOL, FILE_APPEND);
  back_to_create($return, 'SQL: ' . $e->getMessage());
}

header('Location: ' . $return);
exit;
