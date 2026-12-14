<?php require __DIR__ . "/entete.php"; ?>

<ul>
<?php foreach ($lieux as $lieu): ?>
  <li>
    <?= htmlspecialchars($lieu["nom"], ENT_QUOTES, "UTF-8") ?>
    -
    <?= htmlspecialchars($lieu["ville"], ENT_QUOTES, "UTF-8") ?>
    -
    <?= htmlspecialchars($lieu["prix"], ENT_QUOTES, "UTF-8") ?> €
    <a href="lieux.php?id=<?= $lieu["id"] ?>">Voir le lieu</a>
  </li>
<?php endforeach; ?>
</ul>

<?php require __DIR__ . "/pied.php"; ?>