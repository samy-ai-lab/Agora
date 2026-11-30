<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un utilisateur</title>
</head>
<body>
    <h1>Ajouter un utilisateur</h1>

    <form name="sample" method="post" action="traitement.php">
        <p>
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom">
        </p>

        <p>
            <label for="date_naissance">Date de naissance :</label>
            <input type="date" id="date_naissance" name="date_naissance">
        </p>

        <p>
            <label for="telephone">Tél :</label>
            <input type="tel" id="telephone" name="telephone"
                   placeholder="06 00 00 00 00/07 00 00 00 00">
        </p>

        <button type="submit" onclick="return validateForm();"> Envoyer</button>
    </form>
</body>
</html>