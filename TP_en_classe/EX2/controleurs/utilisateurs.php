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
        $erreurs = [];
        $nom = trim($_POST["nom"] ?? "");
        $prenom = trim($_POST["prenom"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $motDePasse = $_POST["mot_de_passe"] ?? "";
        $inscrit = false;

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            if ($nom === "") {
                $erreurs[] = "Le nom est obligatoire.";
            }
            if ($prenom === "") {
                $erreurs[] = "Le prénom est obligatoire.";
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erreurs[] = "L'adresse e-mail n'est pas valide.";
            } elseif (emailExiste($email)) {
                $erreurs[] = "Cette adresse e-mail est déjà utilisée.";
            }
            if (strlen($motDePasse) < 6) {
                $erreurs[] = "Le mot de passe doit contenir au moins 6 caractères.";
            }

            if (empty($erreurs)) {
                $inscrit = ajouterUtilisateur($nom, $prenom, $email, $motDePasse);
                if ($inscrit) {
                    $nom = "";
                    $prenom = "";
                    $email = "";
                } else {
                    $erreurs[] = "Impossible d'enregistrer l'utilisateur.";
                }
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