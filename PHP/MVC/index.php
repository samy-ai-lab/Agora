<?php
declare(strict_types=1);


// ---------- Routeur : seul point d'entrée du site ----------
// Exemples d'URL :
//   index.php                                      -> accueil
//   index.php?cible=capteurs                       -> liste des capteurs
//   index.php?cible=capteurs&fonction=detail&id=2  -> détail d'un capteur

$cible = $_GET["cible"] ?? "accueil";

// Liste blanche : jamais de require direct d'un paramètre non vérifié
$autorises = ["accueil", "capteurs", "utilisateurs"];
$fichier = __DIR__ . "/controleurs/" . $cible . ".php";

if (!in_array($cible, $autorises, true) || !file_exists($fichier)) {
    http_response_code(404);
    $titre = "Page introuvable";
    $message = "La page demandée n'existe pas.";
    require __DIR__ . "/vues/erreur.php";
    exit;
}

try {
    require $fichier;                       // le contrôleur choisit la vue
} catch (Throwable $e) {
    // Détail dans le log, message générique pour le visiteur
    error_log($e->getMessage());
    http_response_code(500);
    $titre = "Erreur";
    $message = "Une erreur est survenue, réessayez plus tard.";
    require __DIR__ . "/vues/erreur.php";
}
?>
