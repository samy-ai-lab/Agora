<?php
$config = require __DIR__ . '/config.php';
require_once __DIR__ . '/includes/header.php';
?>

    <h2>Accueil</h2>
    <p>Bienvenue sur <?php echo $config['nom_site']; ?> !</p>
    <p>Base de données : <?php echo $config['db']; ?> sur <?php echo $config['host']; ?></p>

<?php
require_once __DIR__ . '/includes/footer.php';
?>