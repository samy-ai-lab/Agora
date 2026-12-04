<?php require __DIR__ . "/entete.php"; ?>

<h1><?= htmlspecialchars($titre) ?></h1>

<?php if (count($erreurs) > 0): ?>
    <ul>
        <?php foreach ($erreurs as $erreur): ?>
        <li><?= htmlspecialchars($erreur) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" action="index.php?cible=utilisateurs&fonction=inscription">
    <p>
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>">
    </p>
    <p>
        <label for="prenom">Prénom :</label>
        <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($prenom) ?>">
    </p>
    <button type="submit">S'inscrire</button>
</form>

<?php require __DIR__ . "/pied.php"; ?>
