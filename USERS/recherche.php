<?php
require __DIR__ . '/connexion.php';

$email = trim($_GET['email'] ?? '');
$resultats = null;

if ($email !== '') {
    $stmt = $pdo->prepare("SELECT id, nom, email FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);
    $resultats = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Test injection SQL</title>
</head>
<body>
    <h1>Rechercher un utilisateur par e-mail</h1>

    <form method="get" action="recherche.php">
        <input type="text" name="email" size="30" value="<?php echo htmlspecialchars($email); ?>">
        <button type="submit">Rechercher</button>
    </form>
    <p>Teste avec la saisie : <code>' OR '1'='1</code></p>

    <?php if ($resultats !== null): ?>
        <p>Recherche de : <strong><?php echo htmlspecialchars($email); ?></strong></p>

        <?php if (count($resultats) === 0): ?>
            <p style="color: green;">Aucun utilisateur trouvé : l'injection a échoué.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($resultats as $user): ?>
                    <li><?php echo htmlspecialchars($user['nom'] . ' - ' . $user['email']); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    <?php endif; ?>

    <p><a href="index.php">Retour à l'inscription</a></p>
</body>
</html>
