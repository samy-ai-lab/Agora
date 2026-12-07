<!DOCTYPE HTML>
<html>
	<head>
		<title>Liste des utilisateurs</title>
	</head>
	<body>


<h1>Exemple simple de site en PHP</h1>


<?php
require_once("model/connexion.php");
require_once("model/function.php");

if(isset($_GET["action"]) && $_GET["action"]=="save") {
	if(isset($_GET["id"]) &&  $_GET["id"]!=null) {
		$reponse = updateUser($db, $_GET["id"], $_GET["nom"], $_GET["prenom"]);
		
	} else {
		$reponse = insertUser($db, $_GET["nom"], $_GET["prenom"]);
	}
}


if(isset($_GET["action"]) && ($_GET["action"]=="ajouter" || $_GET["action"]=="modifier")) {
	$nom = "";
	$prenom = "";
	$id = "";
	
	if($_GET["action"]=="modifier") {
		$reponse = selectUserById($db, $_GET["id"]);
		$nom = $reponse["nom"];
		$prenom = $reponse["prenom"];
		$id = $reponse["id"];
	}


include("view/edit.php");
	?>	
	

<?php	
} else { 
	$reponse = selectAllUsers($db);
	require("view/list.php");
}

	</body>
</html>


