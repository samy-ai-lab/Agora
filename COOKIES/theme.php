<?php
$choix = $_GET['choix'] ?? 'clair';
if($choix !== 'clair' && $choix !== 'sombre') {
    $choix = 'clair'; 
}
setcookie('theme', $choix, time() + 3600 * 24 * 30, '/');
header('Location: index.php');
exit;