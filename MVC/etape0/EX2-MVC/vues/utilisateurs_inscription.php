<?php require __DIR__ . "/entete.php"; ?>
<h1><?= htmlspecialchars($titre) ?></h1>

<?php if ($erreurs !== []): ?>
  <p class="erreur">Le formulaire contient des erreurs, corrige-les puis renvoie-le.</p>
<?php endif; ?>

<form method="post" action="index.php?cible=utilisateurs&amp;fonction=inscription" novalidate>
  <label for="nom">Nom</label>
  <input type="text" id="nom" name="nom" maxlength="50" required
         value="<?= htmlspecialchars($valeurs["nom"]) ?>">
  <?php if (isset($erreurs["nom"])): ?><span class="erreur"><?= htmlspecialchars($erreurs["nom"]) ?></span><?php endif; ?>

  <label for="prenom">Prénom</label>
  <input type="text" id="prenom" name="prenom" maxlength="50" required
         value="<?= htmlspecialchars($valeurs["prenom"]) ?>">
  <?php if (isset($erreurs["prenom"])): ?><span class="erreur"><?= htmlspecialchars($erreurs["prenom"]) ?></span><?php endif; ?>

  <label for="email">Email</label>
  <input type="email" id="email" name="email" required
         value="<?= htmlspecialchars($valeurs["email"]) ?>">
  <?php if (isset($erreurs["email"])): ?><span class="erreur"><?= htmlspecialchars($erreurs["email"]) ?></span><?php endif; ?>

  <label for="mot_de_passe">Mot de passe (8 caractères minimum)</label>
  <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" required>
  <?php if (isset($erreurs["mot_de_passe"])): ?><span class="erreur"><?= htmlspecialchars($erreurs["mot_de_passe"]) ?></span><?php endif; ?>

  <label for="confirmation">Confirmation du mot de passe</label>
  <input type="password" id="confirmation" name="confirmation" minlength="8" required>
  <?php if (isset($erreurs["confirmation"])): ?><span class="erreur"><?= htmlspecialchars($erreurs["confirmation"]) ?></span><?php endif; ?>

  <button type="submit">S'inscrire</button>
</form>

<p><a href="index.php?cible=utilisateurs&amp;fonction=liste">Retour à la liste</a></p>
<?php require __DIR__ . "/pied.php"; ?>
