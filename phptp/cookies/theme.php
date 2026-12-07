<?php
$choix_theme = $_GET['theme'] ?? 'clair';
if ($choix_theme != 'clair' && $choix_theme != 'sombre') {
    $choix_theme = 'clair';
}
setcookie('theme', $choix_theme, time() + (86400 * 30), "/"); // expire dans 30 jours
header("Location: index.php");
exit();