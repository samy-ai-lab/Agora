<html>
	<head>
		<title>My PHP Page</title>
	</head>
	<body>
		<h1>Welcome to my PHP Page</h1>
		<?php
		$nom = $_POST["nom"] ?? "";
		$email = $_POST["email"] ?? "";
	echo "Bonjour " . htmlspecialchars($nom);
	echo "Votre e-mail:" . htmlspecialchars($email)
?>
	</body>
</html>