<?php
declare(strict_types=1);

require_once __DIR__ . "/connexion.php";

function listeUtilisateurs(): array
{
    return connexion()->query("SELECT id, nom, prenom FROM users ORDER BY nom")->fetchAll();
}

function ajouterUtilisateur(string $nom, string $prenom): void
{
    $stmt = connexion()->prepare("INSERT INTO users (nom, prenom) VALUES (:nom, :prenom)");
    $stmt->execute(["nom" => $nom, "prenom" => $prenom]);
}
