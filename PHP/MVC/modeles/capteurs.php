<?php
declare(strict_types=1);

require_once __DIR__ . "/connexion.php";

// Modèle : seul endroit où se trouve le SQL. Il retourne des tableaux, jamais de HTML.

function listeCapteurs(): array
{
    // query() est possible ici : aucune donnée du visiteur dans le SQL
    return connexion()->query("SELECT id, nom, valeur, unite FROM capteurs ORDER BY nom")->fetchAll();
}

function capteurParId(int $id): array|false
{
    // Requête préparée : le SQL et la valeur sont envoyés séparément
    $stmt = connexion()->prepare("SELECT id, nom, valeur, unite FROM capteurs WHERE id = :id");
    $stmt->execute(["id" => $id]);
    return $stmt->fetch();                  // une ligne, ou false si l'id n'existe pas
}
