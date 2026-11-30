<?php
$config = require __DIR__ . "/config.php";

// Connexion à la base avec PDO
$dsn = "mysql:host=" . $config["host"] . ";dbname=" . $config["db"] . ";charset=utf8mb4";
try {
    $pdo = new PDO($dsn, $config["user"], $config["pass"], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("Erreur de connexion à la base");
}

// Inscription : INSERT avec une requête préparée
if (isset($_POST["nom"], $_POST["date_naissance"], $_POST["telephone"])) {
    $stmt = $pdo->prepare("INSERT INTO user (nom, date_naissance, telephone) VALUES (:nom, :date_naissance, :telephone)");
    $stmt->execute([
        "nom" => $_POST["nom"],
        "date_naissance" => $_POST["date_naissance"],
        "telephone" => $_POST["telephone"]
    ]);
}

require_once __DIR__ . "/includes/header.php";
?>

<h1>Inscription</h1>
<form method="post">
    <input type="text" name="nom" placeholder="Nom">
    <input type="date" name="date_naissance">
    <input type="text" name="telephone" placeholder="Téléphone">
    <button type="submit">S'inscrire</button>
</form>

<?php
$stmt = $pdo->prepare("SELECT nom, date_naissance, telephone FROM user");
$stmt->execute();
$tous = $stmt->fetchAll();
?>
<h2>Tous les UTILISATEURS</h2>
<?php
foreach ($tous as $user) {
    echo "Nom : " . htmlspecialchars($user['nom']) . " - Date de naissance : " . htmlspecialchars($user['date_naissance']) . " - Téléphone : " . htmlspecialchars($user['telephone']) . "<br>";
}
?>

<?php
require_once __DIR__ . "/includes/footer.php";
?>