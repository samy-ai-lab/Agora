<?php
$config = require_once 'config.php';
require 'includes/header.php';
?>
<main>
    <h1>bienvenue</h1>
    <p>This is the home page.</p>
    <p>Base : <?php echo $config['db']; ?></p>
</main>
<?php
// Test : fichier inexistant
include 'inexistant.php';   // Warning, la page continue
// require 'inexistant.php'; // Fatal error, la page s'arrête

require 'includes/footer.php';

