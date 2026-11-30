<?php
// Affiche les erreurs pour voir la différence (en développement seulement)
ini_set('display_errors', 1);
error_reporting(E_ALL);

$config = require __DIR__ . '/config.php';
require_once __DIR__ . '/includes/header.php';
?>

    <h2>Test avec include</h2>
    <?php include __DIR__ . '/inexistant.php'; ?>
    <p>✅ Ce texte s'affiche : avec include, le script continue (simple Warning).</p>

    <h2>Test avec require</h2>
    <?php require __DIR__ . '/inexistant.php'; ?>
    <p>❌ Ce texte ne s'affiche jamais : avec require, Fatal error, le script s'arrête.</p>

<?php
// Le footer ne s'affiche pas non plus, car le script s'est arrêté avant
require_once __DIR__ . '/includes/footer.php';
?>