<?php
declare(strict_types=1);

require_once __DIR__ . "/../modeles/utilisateurs.php";


$fonction = $_GET["fonction"] ?? "liste";

switch ($fonction) {
    case "liste":
        $utilisateurs = listeUtilisateurs();               // appel au modèle
        $titre = "Liste des utilisateurs";
        $succes = isset($_GET["inscrit"]);                 // message après une inscription réussie
        require __DIR__ . "/../vues/utilisateurs_liste.php";
        break;

    case "inscription":
        $erreurs = [];
        $valeurs = ["nom" => "", "prenom" => "", "email" => ""];

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $valeurs["nom"]    = trim((string) ($_POST["nom"] ?? ""));
            $valeurs["prenom"] = trim((string) ($_POST["prenom"] ?? ""));
            $valeurs["email"]  = trim((string) ($_POST["email"] ?? ""));
            $motDePasse        = (string) ($_POST["mot_de_passe"] ?? "");
            $confirmation      = (string) ($_POST["confirmation"] ?? "");

            if ($valeurs["nom"] === "" || mb_strlen($valeurs["nom"]) > 50) {
                $erreurs["nom"] = "Le nom est obligatoire (50 caractères maximum).";
            }
            if ($valeurs["prenom"] === "" || mb_strlen($valeurs["prenom"]) > 50) {
                $erreurs["prenom"] = "Le prénom est obligatoire (50 caractères maximum).";
            }
            if (filter_var($valeurs["email"], FILTER_VALIDATE_EMAIL) === false) {
                $erreurs["email"] = "L'adresse email n'est pas valide.";
            } elseif (emailExiste($valeurs["email"])) {           // appel au modèle
                $erreurs["email"] = "Cette adresse email est déjà utilisée.";
            }
            if (mb_strlen($motDePasse) < 8) {
                $erreurs["mot_de_passe"] = "Le mot de passe doit contenir au moins 8 caractères.";
            } elseif ($motDePasse !== $confirmation) {
                $erreurs["confirmation"] = "Les deux mots de passe ne correspondent pas.";
            }

            
            if ($erreurs === []) {
                ajouterUtilisateur($valeurs["nom"], $valeurs["prenom"], $valeurs["email"], $motDePasse);
                header("Location: index.php?cible=utilisateurs&fonction=liste&inscrit=1");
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
