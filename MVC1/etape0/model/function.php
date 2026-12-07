<?php
function updateUser($db, $id, $nom, $prenom) {
    $reponse = $db->prepare("update users set nom=?, prenom=? where id=?");
    $reponse->execute(array($nom, $prenom, $id));
}
function insertUser($db, $nom, $prenom) {
    $reponse = $db->prepare("insert into users (nom, prenom) values (?, ?)");
    $reponse->execute(array($nom, $prenom));
}
function selectAllUsers($db) {
    $reponse = $db->prepare("select * from users");
    $reponse->execute();
    return $reponse->fetchAll();
}
function selectUserById($db, $id) {
    $reponse = $db->prepare("select * from users where id=?");
    $reponse->execute(array($id));
    return $reponse->fetch();
}