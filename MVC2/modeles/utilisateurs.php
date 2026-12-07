<?php
declare(strict_types=1);

require_once __DIR__ . "/connexion.php";

function listeUtilisateurs(): array
{
    return connexion()->query("SELECT id, nom, prenom, email FROM utilisateurs ORDER BY nom")->fetchAll();
}

function utilisateurParEmail(string $email): array|false
{
    $stmt = connexion()->prepare("SELECT id, nom, prenom, email FROM utilisateurs WHERE email = :email");
    $stmt->execute(["email" => $email]);
    return $stmt->fetch();
}

function ajouterUtilisateur(string $nom, string $prenom, string $email)
{
    $stmt = connexion()->prepare("INSERT INTO utilisateurs (nom, prenom, email) VALUES (:nom, :prenom, :email)");
    $stmt->execute(["nom" => $nom, "prenom" => $prenom, "email" => $email]);
}