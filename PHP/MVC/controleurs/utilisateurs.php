<?php
declare(strict_types=1);

require_once __DIR__ . "/../modeles/utilisateurs.php";

$fonction = $_GET["fonction"] ?? "liste";

switch ($fonction) {
    case "liste":
        $utilisateurs = listeUtilisateurs();
        $titre = "Liste des utilisateurs";
        require __DIR__ . "/../vues/utilisateurs_liste.php";
        break;

    case "inscription":
        $erreur = "";
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $nom = trim($_POST["nom"] ?? "");
            $prenom = trim($_POST["prenom"] ?? "");
            if ($nom === "" || $prenom === "") {
                $erreur = "Tous les champs sont obligatoires.";
            } else {
                ajouterUtilisateur($nom, $prenom);
                header("Location: index.php?cible=utilisateurs&fonction=liste");
                exit;
            }
        }
        $titre = "Inscription";
        require __DIR__ . "/../vues/utilisateurs_inscription.php";
        break;

    default:
        http_response_code(404);
        $titre = "Page introuvable";
        $message = "Cette fonction n'existe pas.";
        require __DIR__ . "/../vues/erreur.php";
}
