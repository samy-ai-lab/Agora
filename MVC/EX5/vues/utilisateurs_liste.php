<?php require __DIR__ . "/entete.php"; ?>

<h1><?= htmlspecialchars($titre) ?></h1>

<?php if (count($utilisateurs) === 0): ?>
    <p>Aucun utilisateur pour l'instant.</p>
<?php else: ?>
    <table border="1">
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
        </tr>
        <?php foreach ($utilisateurs as $u): ?>
        <tr>
            <td><?= htmlspecialchars($u["nom"]) ?></td>
            <td><?= htmlspecialchars($u["prenom"]) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<p><a href="index.php?cible=utilisateurs&fonction=inscription">Ajouter un utilisateur</a></p>

<?php require __DIR__ . "/pied.php"; ?>
