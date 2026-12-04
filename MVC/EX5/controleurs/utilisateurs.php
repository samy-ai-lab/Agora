<?php
require_once __DIR__ . "/../modeles/utilisateurs.php";

$fonction = $_GET["fonction"] ?? "liste";

if ($fonction === "liste") {
    $utilisateurs = listeUtilisateurs();
    $titre = "Liste des utilisateurs";
    require __DIR__ . "/../vues/utilisateurs_liste.php";

} elseif ($fonction === "inscription") {
    $titre = "Inscription";
    $erreurs = [];
    $nom = "";
    $prenom = "";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $nom = trim($_POST["nom"] ?? "");
        $prenom = trim($_POST["prenom"] ?? "");

        if ($nom === "") {
            $erreurs[] = "Le nom est obligatoire.";
        } elseif (strlen($nom) > 100) {
            $erreurs[] = "Le nom fait 100 caractères maximum.";
        }
        if ($prenom === "") {
            $erreurs[] = "Le prénom est obligatoire.";
        } elseif (strlen($prenom) > 100) {
            $erreurs[] = "Le prénom fait 100 caractères maximum.";
        }

        if (count($erreurs) === 0) {
            ajouterUtilisateur($nom, $prenom);
            header("Location: index.php?cible=utilisateurs&fonction=liste");
            exit;
        }
    }

    require __DIR__ . "/../vues/utilisateurs_inscription.php";

} else {
    http_response_code(404);
    exit("Page introuvable");
}
