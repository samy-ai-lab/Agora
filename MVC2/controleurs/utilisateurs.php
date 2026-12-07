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
        $nom = "";
        $prenom = "";
        $email = "";
        $erreur = "";

        if (isset($_POST["nom"])) {
            $nom = trim($_POST["nom"]);
            $prenom = trim($_POST["prenom"] ?? "");
            $email = trim($_POST["email"] ?? "");

            if ($nom === "" || $prenom === "") {
                $erreur = "Le nom et le prénom sont obligatoires.";
            } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                $erreur = "L'adresse email n'est pas valide.";
            } elseif (utilisateurParEmail($email) !== false) {
                $erreur = "Cette adresse email est déjà utilisée.";
            } else {
                ajouterUtilisateur($nom, $prenom, $email);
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