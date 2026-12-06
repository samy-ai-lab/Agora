<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titre ?? "Capteurs") ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>
    <nav>
      <a href="index.php">Accueil</a>
      <a href="index.php?cible=capteurs&amp;fonction=liste">Capteurs</a>
      <a href="index.php?cible=utilisateurs&amp;fonction=liste">Utilisateurs</a>
      <a href="index.php?cible=utilisateurs&amp;fonction=inscription">Inscription</a>
    </nav>
  </header>
  <main>
