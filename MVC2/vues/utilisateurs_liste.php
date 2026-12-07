<?php require __DIR__ . "/entete.php"; ?>
<h1><?= htmlspecialchars($titre) ?></h1>
<p><a href="index.php?cible=utilisateurs&amp;fonction=inscription">Inscrire un utilisateur</a></p>
<ul>
<?php foreach ($utilisateurs as $u): ?>
  <li><?= htmlspecialchars($u["prenom"]) ?> <?= htmlspecialchars($u["nom"]) ?> : <?= htmlspecialchars($u["email"]) ?></li>
<?php endforeach; ?>
</ul>
<?php require __DIR__ . "/pied.php"; ?>