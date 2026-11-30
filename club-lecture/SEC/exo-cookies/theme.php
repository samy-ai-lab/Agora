<?php
$theme = $_GET['theme'] ?? 'clair';
setcookie('theme', $theme, time() + 3600 * 24 * 30, '/');
header('Location: index.php');
exit;