<?php
require __DIR__ . "/../modeles/connexion.php";
require __DIR__ . "/../modeles/lieux.php";

if (empty($_GET["id"])) {
    $lieux = lister_lieux($pdo);
    require __DIR__ . "/../vues/lieux_liste.php";
} else {
    $id = (int) $_GET["id"];
    $lieu = trouver_lieu($pdo, $id);
    if ($lieu === false) {
        http_response_code(404);
        echo "Lieu introuvable";
        exit;
    }
    require __DIR__ . "/../vues/lieux_detail.php";
}