<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($titre) ?></title>
</head>
<body>
    <nav>
        <a href="index.php?cible=accueil">Accueil</a> |
        <a href="index.php?cible=utilisateurs&fonction=liste">Utilisateurs</a> |
        <a href="index.php?cible=utilisateurs&fonction=inscription">Inscription</a>
    </nav>
