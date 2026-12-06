<?php
declare(strict_types=1);

require_once __DIR__ . "/connexion.php";

function listeCapteurs(): array
{

    return connexion()->query("SELECT id, nom, valeur, unite FROM capteurs ORDER BY nom")->fetchAll();
}

function capteurParId(int $id): array|false
{
    $stmt = connexion()->prepare("SELECT id, nom, valeur, unite FROM capteurs WHERE id = :id");
    $stmt->execute(["id" => $id]);
    return $stmt->fetch();
}
