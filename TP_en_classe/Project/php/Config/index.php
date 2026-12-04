<?php
$config = require_once __DIR__ . '/config.php';

require_once __DIR__ . '/header.php';
?>

<h1>Bienvenue sur la page d'accueil</h1>
<p>Base de données configurée : <strong><?= htmlspecialchars($config['db'], ENT_QUOTES, 'UTF-8') ?></strong> (hôte : <?= htmlspecialchars($config['host'], ENT_QUOTES, 'UTF-8') ?>).</p>

<?php
// Lignes à commenter et décommenter pour faire les tests include et require (validé) :

// include __DIR__ . '/fichier_inexistant.php';

// require __DIR__ . '/fichier_inexistant.php';
?>

<?php
require_once __DIR__ . '/footer.php';
?>