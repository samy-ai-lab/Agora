<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Traitement du formulaire</title>
</head>
<body>
<?php

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "test1";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$erreurs = [];

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    $erreurs[] = "Le formulaire n'a pas été envoyé.";
} else {
    if (isset($_POST["nom"]) && !empty(trim($_POST["nom"]))) {
        $nom = test_input($_POST["nom"]);
    } else {
        $erreurs[] = "Le nom est obligatoire.";
    }

    if (isset($_POST["date_naissance"]) && !empty(trim($_POST["date_naissance"]))) {
        $date_naissance = test_input($_POST["date_naissance"]);
    } else {
        $erreurs[] = "La date de naissance est obligatoire.";
    }

    if (isset($_POST["telephone"]) && !empty(trim($_POST["telephone"]))) {
        $telephone = test_input($_POST["telephone"]);
    } else {
        $erreurs[] = "Le numéro de téléphone est obligatoire.";
    }
}

if (!empty($erreurs)) {
    echo "<h1>Erreur</h1>";
    foreach ($erreurs as $erreur) {
        echo "<p>" . $erreur . "</p>";
    }
    echo '<p><a href="index.php">Retour au formulaire</a></p>';
} else {
    $stmt = $conn->prepare("INSERT INTO user (nom, date_naissance, telephone) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nom, $date_naissance, $telephone);

    if ($stmt->execute()) {
        echo "<h1>Utilisateur ajouté avec succès !</h1>";
        echo "<p>Nom : " . $nom . "</p>";
        echo "<p>Date de naissance : " . $date_naissance . "</p>";
        echo "<p>Téléphone : " . $telephone . "</p>";
    } else {
        echo "<p>Erreur lors de l'ajout : " . $stmt->error . "</p>";
    }
    $stmt->close();


    $result = $conn->query("SELECT COUNT(*) AS total FROM user");
    $row = $result->fetch_assoc();
    echo "<p>Nombre d'utilisateurs dans la base de données : " . $row["total"] . "</p>";

    echo '<p><a href="index.php">Ajouter un autre utilisateur</a></p>';
}

$conn->close();
?>
</body>
</html>