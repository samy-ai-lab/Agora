<?php
session_start();
$_SESSION["pages"] = ($_SESSION["pages"] ?? 0) + 1;
$theme = $_COOKIE["theme"] ?? "clair";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Session</title>
</head>
<body>
    <p>Pages visitées : <?= $_SESSION["pages"] ?></p>
    <p>Thème : <?= htmlspecialchars($theme) ?></p>
    <a href="theme.php?choix=clair">Clair</a>
    <a href="theme.php?choix=sombre">Sombre</a>
    <br>
    <a href="logout.php">Déconnexion</a>
</body>
</html>