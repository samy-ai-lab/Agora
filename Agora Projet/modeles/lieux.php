<?php
function lister_lieux($pdo) {
    $stmt = $pdo->prepare("SELECT id, nom, ville, capacite, prix FROM lieux");
    $stmt->execute();
    return $stmt->fetchAll();
}
function trouver_lieu($pdo, $id) {
    $stmt = $pdo->prepare("SELECT id, nom, ville, capacite, prix, description FROM lieux WHERE id = :id");
    $stmt->execute(["id" => $id]);
    return $stmt->fetch();
}