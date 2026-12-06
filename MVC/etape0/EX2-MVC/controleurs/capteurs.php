<?php
declare(strict_types=1);

require_once __DIR__ . "/../modeles/capteurs.php";


$fonction = $_GET["fonction"] ?? "liste";

switch ($fonction) {
    case "liste":
        $capteurs = listeCapteurs();                       // appel au modèle
        $titre = "Liste des capteurs";
        require __DIR__ . "/../vues/capteurs_liste.php";
        break;

    case "detail":
        $id = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
        $capteur = $id === false ? false : capteurParId($id);

        if ($capteur === false) {
            http_response_code(404);
            $titre = "Capteur introuvable";
            $message = "Ce capteur n'existe pas.";
            require __DIR__ . "/../vues/erreur.php";
            break;
        }

        $titre = $capteur["nom"];
        require __DIR__ . "/../vues/capteurs_detail.php";
        break;

    default:
        http_response_code(404);
        $titre = "Page introuvable";
        $message = "Cette fonction n'existe pas.";
        require __DIR__ . "/../vues/erreur.php";
}
