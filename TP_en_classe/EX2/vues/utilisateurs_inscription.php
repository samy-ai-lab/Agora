<?php require __DIR__ . "/entete.php"; ?>
<h1><?= htmlspecialchars((string) ($titre ?? "Inscription")) ?></h1>

<?php if (!empty($inscrit)): ?>
  <p>Inscription réussie ! <a href="index.php?cible=utilisateurs&amp;fonction=liste">Voir la liste des utilisateurs</a></p>
<?php endif; ?>

<?php if (!empty($erreurs)): ?>
  <ul>
  <?php foreach ($erreurs as $err): ?>
    <li><?= htmlspecialchars((string) $err) ?></li>
  <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="post" action="index.php?cible=utilisateurs&amp;fonction=inscription">
  <p>
    <label for="nom">Nom :</label>
    <input type="text" id="nom" name="nom" value="<?= htmlspecialchars((string) ($nom ?? "")) ?>" required>
  </p>
  <p>
    <label for="prenom">Prénom :</label>
    <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars((string) ($prenom ?? "")) ?>" required>
  </p>
  <p>
    <label for="email">E-mail :</label>
    <input type="email" id="email" name="email" value="<?= htmlspecialchars((string) ($email ?? "")) ?>" required>
  </p>
  <p>
    <label for="mot_de_passe">Mot de passe :</label>
    <input type="password" id="mot_de_passe" name="mot_de_passe" required>
  </p>
  <p>
    <button type="submit">S'inscrire</button>
  </p>
</form>

<p><a href="index.php?cible=utilisateurs&amp;fonction=liste">Retour à la liste</a></p>
<?php require __DIR__ . "/pied.php"; ?>