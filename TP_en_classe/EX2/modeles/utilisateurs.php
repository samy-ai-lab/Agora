<?php
declare(strict_types=1);

require_once __DIR__ . "/connexion.php";

function listeUtilisateurs(): array
{
    $sql = "SELECT id, nom, prenom, email FROM utilisateurs ORDER BY nom, prenom";
    return connexion()->query($sql)->fetchAll();
}

function emailExiste(string $email): bool
{
    $stmt = connexion()->prepare("SELECT id FROM utilisateurs WHERE email = :email");
    $stmt->execute(["email" => $email]);
    return $stmt->fetch() !== false;
}

function ajouterUtilisateur(string $nom, string $prenom, string $email, string $motDePasse): bool
{
    $hash = password_hash($motDePasse, PASSWORD_DEFAULT);

    $stmt = connexion()->prepare(
        "INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe)
         VALUES (:nom, :prenom, :email, :mot_de_passe)"
    );

    return $stmt->execute([
        "nom"          => $nom,
        "prenom"       => $prenom,
        "email"        => $email,
        "mot_de_passe" => $hash,
    ]);
}