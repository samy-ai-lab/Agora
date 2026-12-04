<?php
$config = require_once __DIR__ . '/config.php';
$dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";

try {
    $pdo = new PDO($dsn, $config['user'], $config['pass'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("Erreur de connexion à la base de données.");
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nom !== '' && $email !== '') {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (nom, email) VALUES (:nom, :email)");
            $stmt->execute([
                'nom'   => $nom,
                'email' => $email
            ]);
            $idCree = $pdo->lastInsertId();
            $message = "Utilisateur ajouté avec succès (ID : " . $idCree . ").";
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $message = "Erreur lors de l'enregistrement.";
        }
    } else {
        $message = "Veuillez remplir tous les champs.";
    }
}

$stmtListe = $pdo->query("SELECT id, nom, email FROM users ORDER BY id DESC");
$utilisateurs = $stmtListe->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice PDO - Table users</title>
</head>
<body>
    <h1>Inscription utilisateur (PDO & Requêtes préparées)</h1>

    <?php if ($message !== ''): ?>
        <p><strong><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></strong></p>
    <?php endif; ?>

    <form action="index.php" method="post">
        <p>
            <label for="nom">Nom :</label><br>
            <input type="text" id="nom" name="nom" required>
        </p>
        <p>
            <label for="email">E-mail :</label><br>
            <input type="text" id="email" name="email" required>
        </p>
        <button type="submit">Inscrire</button>
    </form>

    <hr>

    <h2>Liste des utilisateurs inscrits (<?= count($utilisateurs) ?>)</h2>
    <?php if (empty($utilisateurs)): ?>
        <p>Aucun utilisateur enregistré pour le moment.</p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>E-mail</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($utilisateurs as $u): ?>
                    <tr>
                        <td><?= htmlspecialchars((string)$u['id'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($u['nom'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>