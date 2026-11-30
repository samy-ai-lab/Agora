<?php
session_start();

if (isset($_GET["theme"])) {
  setcookie("theme", $_GET["theme"], [
    "expires" => time() + 3600 * 24 * 30,
    "path" => "/",
    "secure" => false,
    "httponly" => true,
    "samesite" => "Lax"
  ]);
  header("Location: index.php");
  exit;
}

$_SESSION["pages"] = ($_SESSION["pages"] ?? 0) + 1;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Sessions et cookies</title>
</head>
<body>
  <p>Pages visitées : <?php echo $_SESSION["pages"]; ?></p>
  <p>Thème : <?php echo htmlspecialchars($_COOKIE["theme"] ?? "clair"); ?></p>

  <a href="index.php?theme=clair">Clair</a>
  <a href="index.php?theme=sombre">Sombre</a>
  <a href="logout.php">Déconnexion</a>
</body>
</html>
