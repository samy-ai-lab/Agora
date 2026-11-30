<?php
require 'connexion.php';

//Q2
if (isset($_POST['nom']) && isset($_POST['email'])) {
    $stmt = $pdo->prepare("INSERT INTO users (nom, email) VALUES (:nom, :email)");
    $stmt->execute(["nom" => $_POST['nom'], "email" => $_POST['email']]);
}

//Q4
if (isset($_POST['recherche'])) {
    $stmt = $pdo->prepare("SELECT id, nom FROM users WHERE email = :email");
    $stmt->execute(["email" => $_POST['recherche']]);
    $user = $stmt->fetch();
}

//Q4
$stmt = $pdo->prepare("SELECT id, nom, email FROM users");
$stmt->execute();
$tous = $stmt->fetchAll();
?>

<html>
<head>
    <title>utilisateurs</title>
</head>
<body>

    <h1><Inp></Inp>inscription</h1>
    <form method="post">
        <input type="text" name="nom" placeholder="Nom">
        <input type="email" name="email" placeholder="Email">
        <button type="submit">S'inscrire</button>
    </form>

    <h2>liste des utilisateurs</h2>
    <?php foreach ($tous as $row) { ?>
        <p><?php echo htmlspecialchars($row["nom"]); ?> - <?php echo htmlspecialchars($row["email"]); ?></p>
    <?php } ?>

    <h2>test injection</h2>
    <form method="post">
        <input type="text" name="recherche">
        <button type="submit">Chercher</button>
    </form>
    <?php
    if (isset($_POST['recherche'])) {
        if ($user) {
            echo "uttilisateur trouvé ets " . htmlspecialchars($user["nom"]);
        } else {
            echo "aucun utilisateur trouvél'injection a échoué";
        }
    }
    ?>
</body>
</html>