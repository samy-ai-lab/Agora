<?php require __DIR__ . "/entete.php"; ?>
<h1><?= htmlspecialchars($titre) ?></h1>

<?php if ($erreur !== ""): ?>
  <p><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form action="index.php?cible=utilisateurs&amp;fonction=inscription" method="post">
  <label for="nom">Nom :</label>
  <input type="text" id="nom" name="nom">

  <label for="prenom">Prénom :</label>
  <input type="text" id="prenom" name="prenom">

  <button type="submit">S'inscrire</button>
</form>
<?php require __DIR__ . "/pied.php"; ?>
