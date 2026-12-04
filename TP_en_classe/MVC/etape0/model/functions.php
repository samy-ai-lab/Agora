<?php

function updateUser($db, $nom, $prenom, $id) {
    $reponse = $db->prepare("update users set nom = ?, prenom = ? where id = ?");
	$reponse->execute(array($nom, $prenom, $id));
    return $reponse;
}
function insertUser($db, $nom, $prenom) {
    $reponse = $db->prepare("insert into users (nom,prenom) values (?,?)");
    $reponse->execute(array($nom, $prenom));
    return $reponse;
}