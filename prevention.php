<?php
// Redirection prévention : à inclure tout en haut de chaque page principale
if (session_status() === PHP_SESSION_NONE) session_start();

// Ne pas rediriger sur la page de prévention elle-même ni sur la page description
$current = basename($_SERVER['PHP_SELF']);
if (
    $current !== 'loading.php' &&
    $current !== 'description.php'
) {
    header('Location: loading.php');
    exit;
}
