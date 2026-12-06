<?php
declare(strict_types=1);

require_once __DIR__ . "/connexion.php";


function listeUtilisateurs(): array
{

    return connexion()
        ->query("SELECT id, nom, prenom, email, date_inscription FROM utilisateurs ORDER BY nom, prenom")
        ->fetchAll();
}

function emailExiste(string $email): bool
{

    $stmt = connexion()->prepare("SELECT 1 FROM utilisateurs WHERE email = :email");
    $stmt->execute(["email" => $email]);
    return $stmt->fetchColumn() !== false;
}

function ajouterUtilisateur(string $nom, string $prenom, string $email, string $motDePasse): int
{

    $hash = password_hash($motDePasse, PASSWORD_DEFAULT);

    $stmt = connexion()->prepare(
        "INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe)
         VALUES (:nom, :prenom, :email, :mot_de_passe)"
    );
    $stmt->execute([
        "nom"          => $nom,
        "prenom"       => $prenom,
        "email"        => $email,
        "mot_de_passe" => $hash,
    ]);

    return (int) connexion()->lastInsertId();
}
