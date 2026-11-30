<?php
require __DIR__ . '/connexion.php';

$erreurs = [];
$message = '';
$nom   = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom   = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nom === '') {
        $erreurs[] = "Le nom est obligatoire.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "E-mail invalide.";
    }

    if (empty($erreurs)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (nom, email) VALUES (:nom, :email)");
            $stmt->execute(['nom' => $nom, 'email' => $email]);
            $message = "Utilisateur n°" . $pdo->lastInsertId() . " ajouté.";
            $nom   = '';
            $email = '';
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $erreurs[] = "Cet e-mail est déjà inscrit.";
            } else {
                error_log($e->getMessage());
                $erreurs[] = "Erreur lors de l'inscription.";
            }
        }
    }
}

$users = $pdo->query("SELECT id, nom, email FROM users ORDER BY id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Utilisateur</title>
</head>
<body>
    <h1>Inscription</h1>

    <?php foreach ($erreurs as $erreur): ?>
        <p style="color: red;"><?php echo htmlspecialchars($erreur); ?></p>
    <?php endforeach; ?>

    <?php if ($message !== ''): ?>
        <p style="color: green;"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="post" action="index.php">
        <p>
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($nom); ?>">
        </p>
        <p>
            <label for="email">E-mail :</label>
            <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
        </p>
        <button type="submit">S'inscrire</button>
    </form>

    <h2>Liste des utilisateurs (<?php echo count($users); ?>)</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>id</th>
            <th>Nom</th>
            <th>E-mail</th>
        </tr>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo htmlspecialchars($user['nom']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p><a href="recherche.php">Tester l'injection SQL</a></p>
</body>
</html>
