<?php

$cible = $_GET["cible"] ?? "accueil";

$autorises = ["accueil", "utilisateurs"];
if (!in_array($cible, $autorises, true)) {
    http_response_code(404);
    exit("Page introuvable");
}

require __DIR__ . "/controleurs/" . $cible . ".php";
