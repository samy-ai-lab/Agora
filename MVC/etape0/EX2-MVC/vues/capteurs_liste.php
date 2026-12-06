<?php require __DIR__ . "/entete.php"; ?>
<h1><?= htmlspecialchars($titre) ?></h1>
<ul>
<?php foreach ($capteurs as $c): ?>
  <li>
    <a href="index.php?cible=capteurs&amp;fonction=detail&amp;id=<?= (int) $c["id"] ?>">
      <?= htmlspecialchars($c["nom"]) ?>
    </a>
    : <?= htmlspecialchars((string) $c["valeur"]) ?> <?= htmlspecialchars($c["unite"]) ?>
  </li>
<?php endforeach; ?>
</ul>
<?php require __DIR__ . "/pied.php"; ?>
