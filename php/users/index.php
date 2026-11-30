<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/config.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("Erreur de connexion à la base");
}

if (isset($_POST['nom'])) {
    $stmt = $pdo->prepare("INSERT INTO users (nom, date_naissance, telephone) VALUES (:nom, :date_naissance, :telephone)");
    $stmt->execute([
        "nom" => $_POST['nom'],
        "date_naissance" => $_POST['date_naissance'],
        "telephone" => $_POST['telephone']
    ]);
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT id_user, nom, date_naissance, telephone FROM users");
$stmt->execute();
$utilisateurs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Utilisateurs</title>
</head>
<body>
    <h1>Inscription</h1>

    <form method="post">
        <p>
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" required>
        </p>
        <p>
            <label for="date_naissance">Date de naissance :</label>
            <input type="date" id="date_naissance" name="date_naissance" required>
        </p>
        <p>
            <label for="telephone">Téléphone :</label>
            <input type="text" id="telephone" name="telephone" required>
        </p>
        <button type="submit">S'inscrire</button>
    </form>

    <h2>Liste des utilisateurs</h2>

    <table>
        <thead>
            <tr>
                <th scope="col">Id</th>
                <th scope="col">Nom</th>
                <th scope="col">Date de naissance</th>
                <th scope="col">Téléphone</th>
            </tr>
        </thead>
        <?php // pour montrer que les utilisateurs s'affiche dans le tableau ?>
        <tbody>
            <?php foreach ($utilisateurs as $u): ?>
                <tr>
                    <td><?php echo htmlspecialchars($u['id_user']); ?></td>
                    <td><?php echo htmlspecialchars($u['nom']); ?></td>
                    <td><?php echo htmlspecialchars($u['date_naissance']); ?></td>
                    <td><?php echo htmlspecialchars($u['telephone']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>