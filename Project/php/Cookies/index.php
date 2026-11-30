<?php
session_start();
if (!isset($_SESSION['visites']))
{
    $_SESSION['visites'] = 0;
}
else
{
    $_SESSION['visites']++;
}
?>
<html>
<head>
    <title>Session</title>
</head>
<body>
    <h1>Session</h1>
    <p>Nombre de visites : <?php echo $_SESSION['visites']; ?></p>
    <p><a href="index.php">Recharger la page</a></p>
    <p><a href="logout.php">Se déconnecter</a></p>

</body>
</html>