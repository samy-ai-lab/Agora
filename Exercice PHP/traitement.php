<?php
$nom = $_POST["nom"] ?? "";
$email = $_POST["email"] ?? "";

echo "Nom : " . htmlspecialchars($nom) . "<br>";
echo "E-mail : " . htmlspecialchars($email);
?>