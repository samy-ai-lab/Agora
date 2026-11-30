<?php
$config = require __DIR__ . "/config.php";
require_once __DIR__ . "/includes/header.php";
?>

<h1>Bienvenue sur le site de <?= $config["nom"] ?></h1>
</h1>
<p>Base : <?= $config["db"] ?></p>

<?php
require_once __DIR__ . "/includes/footer.php";
?>

