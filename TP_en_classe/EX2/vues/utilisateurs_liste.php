<?php require __DIR__ . "/entete.php"; ?>
<h1><?= htmlspecialchars($titre) ?></h1>

<p><a href="index.php?cible=utilisateurs&amp;fonction=inscription">Ajouter un utilisateur (inscription)</a></p>

<?php if (empty($utilisateurs)): ?>
  <p>Aucun utilisateur inscrit pour le moment.</p>
<?php else: ?>
  <ul>
  <?php foreach ($utilisateurs as $u): ?>
    <li>
      <?= htmlspecialchars($u["prenom"]) ?> <?= htmlspecialchars($u["nom"]) ?>
      (<?= htmlspecialchars($u["email"]) ?>)
    </li>
  <?php endforeach; ?>
  </ul>
<?php endif; ?>

<?php require __DIR__ . "/pied.php"; ?>