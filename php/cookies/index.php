<?php
session_start();
if (!isset($_SESSION['nb_pages'])) {
    $_SESSION['nb_pages'] = 0;
}
$_SESSION['nb_pages']++;


$theme = $_COOKIE['theme'] ?? 'clair';
if ($theme !== 'sombre') {
    $theme = 'clair';
}
$fond = ($theme === 'sombre') ? '#333' : '#f5f5f5';
$texte = ($theme === 'sombre') ? '#fff' : '#333';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Cookies</title>
</head>
<body style="background-color: <?php echo $fond; ?>; color: <?php echo $texte; ?>;">
<h1>Cookies</h1>
<p>Nombre de visites : <?php echo $_SESSION['nb_pages']; ?></p>
<p><a href="index.php">recharger la page</a></p>
<p><a href="logout.php">Se déconnecter</a></p>

<p>Thème actuel : <?php echo $theme; ?></p>
<a href="theme.php?theme=clair">Thème clair</a> | <a href="theme.php?theme=sombre">Thème sombre</a></body>
</html>