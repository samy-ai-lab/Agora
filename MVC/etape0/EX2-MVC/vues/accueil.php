<?php require __DIR__ . "/entete.php"; ?>
<h1><?= htmlspecialchars($titre) ?></h1>
<p>Bienvenue sur la démonstration MVC.</p>
<p><a href="index.php?cible=capteurs&amp;fonction=liste">Voir la liste des capteurs</a></p>
<p><a href="index.php?cible=utilisateurs&amp;fonction=liste">Voir la liste des utilisateurs</a></p>
<?php require __DIR__ . "/pied.php"; ?>
