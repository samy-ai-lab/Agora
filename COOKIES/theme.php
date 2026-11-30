<?php
$choix = $_GET['choix'] ?? 'clair';
if ($choix !== 'clair' && $choix !== 'sombre') {
    $choix = 'clair'; // Valeur par défaut si le choix n'est pas valide
}
setcookie('theme', $choix, time() + 3600 * 24 * 30, '/'); // Cookie valable pendant 30 jours
header('Location: index.php');
exit;