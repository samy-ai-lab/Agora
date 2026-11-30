<?php
session_start();

//Q1
if (!isset($_SESSION["nbvisites"])) 
{
    $_SESSION["nbvisites"] = 0;
}
$_SESSION["nbvisites"]++;

echo "nb de pages visitées = " . $_SESSION["nbvisites"];

//Q2
    $theme = $_COOKIE['theme'] ?? 'clair';
    $fond = ($theme === 'sombre') ? '#333' : '#fff';
    $texte = ($theme === 'sombre') ? '#fff' : '#000';
    
?>

    <html>
    <head>
        <title>session</title>
    </head>

    <body style="background: <?php echo $fond; ?>; color: <?php echo $texte; ?>;">
        <h1>session</h1>

        <p>nb visites : <?php echo $_SESSION['visites']; ?></p>
        <p><a href="index.php">Recharger la page</a></p>

        <p>theme : <?php echo $theme; ?></p>
        <p><a href="theme.php?theme=clair">Thèzzzme clair</a> | <a href="theme.php?theme=sombre">theme sombre</a></p>

        <p><a href="logout.php">Se déconnecter</a></p>
    </body>
    </html>


