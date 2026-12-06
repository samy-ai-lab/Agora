<?php require __DIR__ . "/entete.php"; ?>
<h1><?= htmlspecialchars($titre) ?></h1>
<ul>
<?php foreach ($utilisateurs as $u): ?>
  <li><?= htmlspecialchars($u["nom"]) ?> <?= htmlspecialchars($u["prenom"]) ?></li>
<?php endforeach; ?>
</ul>
<p><a href="index.php?cible=utilisateurs&amp;fonction=inscription">Inscrire un utilisateur</a></p>
<?php require __DIR__ . "/pied.php"; ?>
