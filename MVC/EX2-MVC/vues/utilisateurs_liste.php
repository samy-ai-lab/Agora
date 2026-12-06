<?php require __DIR__ . "/entete.php"; ?>
<h1><?= htmlspecialchars($titre) ?></h1>

<?php if ($succes): ?>
  <p class="succes">Inscription réussie, bienvenue !</p>
<?php endif; ?>

<?php if (count($utilisateurs) === 0): ?>
  <p>Aucun utilisateur pour le moment.</p>
<?php else: ?>
  <table>
    <thead>
      <tr><th>Nom</th><th>Prénom</th><th>Email</th><th>Inscrit le</th></tr>
    </thead>
    <tbody>
    <?php foreach ($utilisateurs as $u): ?>
      <tr>
        <td><?= htmlspecialchars($u["nom"]) ?></td>
        <td><?= htmlspecialchars($u["prenom"]) ?></td>
        <td><?= htmlspecialchars($u["email"]) ?></td>
        <td><?= htmlspecialchars(date("d/m/Y", strtotime($u["date_inscription"]))) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>

<p><a href="index.php?cible=utilisateurs&amp;fonction=inscription">Inscrire un nouvel utilisateur</a></p>
<?php require __DIR__ . "/pied.php"; ?>
