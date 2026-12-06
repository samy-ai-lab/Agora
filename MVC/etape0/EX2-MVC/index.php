<?php
declare(strict_types=1);

$cible = $_GET["cible"] ?? "accueil";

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
    require $fichier;
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    $titre = "Erreur";
    $message = "Une erreur est survenue, réessayez plus tard.";
    require __DIR__ . "/vues/erreur.php";
}
?>
