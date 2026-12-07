<?php require __DIR__ . "/entete.php"; ?>
<h1><?= htmlspecialchars($titre) ?></h1>

<?php if ($erreur !== ""): ?>
  <p><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form method="post" action="index.php?cible=utilisateurs&amp;fonction=inscription">
  <p>
    <label for="nom">Nom :</label>
    <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>" required>
  </p>
  <p>
    <label for="prenom">Prénom :</label>
    <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($prenom) ?>" required>
  </p>
  <p>
    <label for="email">Email :</label>
    <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
  </p>
  <button type="submit">S'inscrire</button>
</form>

<p><a href="index.php?cible=utilisateurs&amp;fonction=liste">Retour à la liste</a></p>
<?php require __DIR__ . "/pied.php"; ?>