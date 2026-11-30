<?php
require __DIR__ . "/connexion.php";

if (!empty($_POST["nom"]) && !empty($_POST["email"])) {
  $stmt = $pdo->prepare("INSERT INTO users (nom, email) VALUES (:nom, :email)");
  $stmt->execute(["nom" => $_POST["nom"], "email" => $_POST["email"]]);
}

$resultat = null;
if (isset($_GET["email"])) {
  $stmt = $pdo->prepare("SELECT id, nom FROM users WHERE email = :email");
  $stmt->execute(["email" => $_GET["email"]]);
  $resultat = $stmt->fetchAll();
}

$stmt = $pdo->prepare("SELECT id, nom, email FROM users");
$stmt->execute();
$users = $stmt->fetchAll();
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
    <label for="nom">Nom :</label>
    <input type="text" id="nom" name="nom">

    <label for="email">Email :</label>
    <input type="text" id="email" name="email">

    <button type="submit">S'inscrire</button>
  </form>

  <h2>Liste des utilisateurs</h2>
  <ul>
    <?php foreach ($users as $user) { ?>
      <li><?php echo $user["id"] . " - " . htmlspecialchars($user["nom"]) . " - " . htmlspecialchars($user["email"]); ?></li>
    <?php } ?>
  </ul>

  <h2>Recherche par email</h2>
  <form method="get">
    <input type="text" name="email">
    <button type="submit">Chercher</button>
  </form>

  <?php if ($resultat !== null) { ?>
    <p>Résultats trouvés : <?php echo count($resultat); ?></p>
  <?php } ?>
</body>
</html>
