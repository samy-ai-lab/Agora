<?php require __DIR__ . "/entete.php"; ?>
<h1><?= htmlspecialchars($titre) ?></h1>
<p>Valeur : <strong><?= htmlspecialchars((string) $capteur["valeur"]) ?> <?= htmlspecialchars($capteur["unite"]) ?></strong></p>
<p><a href="index.php?cible=capteurs&amp;fonction=liste">Retour à la liste</a></p>
<?php require __DIR__ . "/pied.php"; ?>
