<!DOCTYPE HTML>
<html>
	<head>
		<title>Liste des utilisateurs</title>
	</head>
	<body>


<h1>Exemple simple de site en PHP</h1>


<?php

require("modele/connexion.php");
require("modele/fonctions.php");

if(isset($_GET["action"]) && $_GET["action"]=="save") {
	if(isset($_GET["id"]) &&  $_GET["id"]!=null) {
		$reponse = updateUsers($db, $_GET["nom"],$_GET["prenom"], $_GET["id"]);
		
	} else {
		$reponse = insertUsers($db, $_GET["nom"],$_GET["prenom"]);
	}
}


if(isset($_GET["action"]) && ($_GET["action"]=="ajouter" || $_GET["action"]=="modifier")) {
	
	$nom = "";
	$prenom = "";
	$id = "";
	
	if($_GET["action"]=="modifier") {
	
		$reponse=selectUser($db,$_GET["id"]);

    while($user = $reponse->fetch()){
		$nom = $user["nom"];		
		$prenom = $user["prenom"];		
		$id = $user["id"];
	}
}
	include("vues/edit.php");
	?>	
	


<?php	
} else { 
	
		$reponse=selectAllUsers($db);
		include ("vues/list.php");
 } ?>	
	</body>
</html>


