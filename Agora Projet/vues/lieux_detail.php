<?php require __DIR__ . "/entete.php"; ?>

<h1><?= htmlspecialchars($lieu["nom"], ENT_QUOTES, "UTF-8") ?></h1>
<p>Ville : <?= htmlspecialchars($lieu["ville"], ENT_QUOTES, "UTF-8") ?></p>
<p>Capacité : <?= htmlspecialchars($lieu["capacite"], ENT_QUOTES, "UTF-8") ?> personnes</p>
<p>Prix : <?= htmlspecialchars($lieu["prix"], ENT_QUOTES, "UTF-8") ?> €</p>
<p><?= htmlspecialchars($lieu["description"] ?? "", ENT_QUOTES, "UTF-8") ?></p>

<?php require __DIR__ . "/pied.php"; ?>